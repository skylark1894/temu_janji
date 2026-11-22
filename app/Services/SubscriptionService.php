<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\ServicePackage;
use App\Models\SubscriptionPlan;
use App\Models\Vendor;
use App\Models\VendorSubscription;

class SubscriptionService
{
    public function __construct(
        protected NotificationService $notifications
    ) {}

    public function getActivePlan(Vendor $vendor): ?SubscriptionPlan
    {
        return $vendor->effectivePlan();
    }

    /**
     * FR-12: Check whether vendor can activate another service under current plan.
     */
    public function canActivateService(Vendor $vendor, ?int $ignorePackageId = null): array
    {
        $plan = $this->getActivePlan($vendor);
        if (!$plan) {
            return [
                'allowed' => true,
                'current' => 0,
                'limit' => null,
                'plan_name' => 'Free',
                'message' => null,
            ];
        }

        $query = ServicePackage::where('vendor_id', $vendor->id)
            ->where('status', 'active');

        if ($ignorePackageId) {
            $query->where('id', '!=', $ignorePackageId);
        }

        $currentActive = $query->count();

        if ($plan->isUnlimitedServices()) {
            return [
                'allowed' => true,
                'current' => $currentActive,
                'limit' => null,
                'plan_name' => $plan->name,
                'message' => null,
            ];
        }

        $allowed = $currentActive < $plan->max_services;

        return [
            'allowed' => $allowed,
            'current' => $currentActive,
            'limit' => $plan->max_services,
            'plan_name' => $plan->name,
            'message' => $allowed
                ? null
                : "Batas layanan aktif paket {$plan->name} ({$plan->max_services} layanan) telah tercapai. Silakan upgrade paket untuk menambah layanan aktif.",
        ];
    }

    /**
     * FR-12 / Business Model Sec 3: Enforce max images per service.
     */
    public function canUseImages(Vendor $vendor, int $imageCount): array
    {
        $plan = $this->getActivePlan($vendor);
        $limit = $plan?->max_images_per_service ?? 3;

        $allowed = $imageCount <= $limit;

        return [
            'allowed' => $allowed,
            'limit' => $limit,
            'plan_name' => $plan?->name ?? 'Free',
            'message' => $allowed
                ? null
                : "Jumlah foto per layanan melebihi batas paket {$plan?->name} (maksimal {$limit} foto).",
        ];
    }

    /**
     * Business Model Sec 3 & 8: 14-day free trial once per vendor for Pro or Premium.
     */
    public function startTrial(Vendor $vendor, SubscriptionPlan $plan, string $billingCycle = 'monthly'): array
    {
        if ($vendor->has_used_trial) {
            return [
                'success' => false,
                'message' => 'Uji coba gratis 14 hari hanya berlaku satu kali per vendor.',
            ];
        }

        if ($plan->trial_days <= 0) {
            return [
                'success' => false,
                'message' => 'Paket ini tidak memiliki periode uji coba gratis.',
            ];
        }

        VendorSubscription::where('vendor_id', $vendor->id)
            ->whereIn('status', ['active', 'trialing', 'grace_period'])
            ->update(['status' => 'cancelled']);

        $trialEnd = now()->addDays($plan->trial_days);

        $sub = VendorSubscription::create([
            'vendor_id' => $vendor->id,
            'subscription_plan_id' => $plan->id,
            'billing_cycle' => $billingCycle,
            'start_date' => now()->toDateString(),
            'end_date' => $trialEnd->toDateString(),
            'trial_ends_at' => $trialEnd,
            'status' => 'trialing',
            'price_paid' => 0,
        ]);

        $vendor->update([
            'has_used_trial' => true,
            'commission_rate' => $plan->commission_rate,
        ]);

        $this->notifications->notifyVendor(
            $vendor,
            'subscription_trial',
            "Uji Coba {$plan->name} Aktif!",
            "Nikmati komisi {$plan->commission_rate}% dan fitur {$plan->name} selama {$plan->trial_days} hari hingga {$trialEnd->format('d M Y')}.",
            route('mitra.langganan')
        );

        return [
            'success' => true,
            'subscription' => $sub,
            'message' => "Uji coba gratis {$plan->trial_days} hari paket {$plan->name} berhasil diaktifkan!",
        ];
    }

    /**
     * FR-33 / Business Model Sec 8: Upgrade immediately via Midtrans (prorated) or schedule downgrade.
     */
    public function changePlan(Vendor $vendor, SubscriptionPlan $targetPlan, string $billingCycle, MidtransService $midtrans): array
    {
        $currentSub = $vendor->activeSubscription()->with('plan')->first();
        $currentPlan = $currentSub?->plan ?? SubscriptionPlan::where('slug', 'free')->first();

        // Schedule downgrade if moving to lower priority while current paid period is active
        if (
            $currentSub &&
            $currentPlan &&
            $targetPlan->catalog_priority < $currentPlan->catalog_priority &&
            in_array($currentSub->status, ['active', 'trialing']) &&
            $currentSub->end_date &&
            $currentSub->end_date->isFuture() &&
            ($currentPlan->price_monthly > 0 || $currentSub->status === 'trialing')
        ) {
            $currentSub->update(['pending_plan_id' => $targetPlan->id]);

            $this->notifications->notifyVendor(
                $vendor,
                'subscription_downgrade',
                'Downgrade Paket Dijadwalkan',
                "Paket {$targetPlan->name} akan berlaku otomatis pada akhir periode aktif ({$currentSub->end_date->format('d M Y')}).",
                route('mitra.langganan')
            );

            return [
                'mode' => 'scheduled_downgrade',
                'plan' => $targetPlan,
                'effective_at' => $currentSub->end_date->format('d M Y'),
                'message' => "Perubahan ke paket {$targetPlan->name} dijadwalkan berlaku pada {$currentSub->end_date->format('d M Y')}.",
            ];
        }

        // Immediate Free activation (no payment needed)
        if (($billingCycle === 'yearly' ? $targetPlan->price_yearly : $targetPlan->price_monthly) <= 0) {
            VendorSubscription::where('vendor_id', $vendor->id)
                ->whereIn('status', ['active', 'trialing', 'grace_period'])
                ->update(['status' => 'cancelled']);

            $sub = VendorSubscription::create([
                'vendor_id' => $vendor->id,
                'subscription_plan_id' => $targetPlan->id,
                'billing_cycle' => $billingCycle,
                'start_date' => now()->toDateString(),
                'end_date' => null,
                'status' => 'active',
                'price_paid' => 0,
            ]);

            $vendor->update(['commission_rate' => $targetPlan->commission_rate]);
            $deactivated = $this->enforceServiceLimitAfterDowngrade($vendor, $targetPlan);

            return [
                'mode' => 'activated_free',
                'subscription' => $sub,
                'deactivated_count' => $deactivated,
                'message' => "Paket {$targetPlan->name} kini aktif.",
            ];
        }

        // Calculate upgrade amount with prorated credit if upgrading mid-cycle from paid active sub
        $baseAmount = $billingCycle === 'yearly' ? $targetPlan->price_yearly : $targetPlan->price_monthly;
        $amount = $baseAmount;

        if (
            $currentSub &&
            $currentSub->status === 'active' &&
            $currentSub->price_paid > 0 &&
            $currentSub->start_date &&
            $currentSub->end_date &&
            $currentSub->end_date->isFuture() &&
            $targetPlan->catalog_priority > ($currentPlan?->catalog_priority ?? 1)
        ) {
            $totalDays = max(1, $currentSub->start_date->diffInDays($currentSub->end_date));
            $remainingDays = max(0, now()->startOfDay()->diffInDays($currentSub->end_date, false));
            $unusedCredit = (int) round($currentSub->price_paid * ($remainingDays / $totalDays));
            $amount = max(0, $baseAmount - $unusedCredit);
        }

        $sub = VendorSubscription::create([
            'vendor_id' => $vendor->id,
            'subscription_plan_id' => $targetPlan->id,
            'billing_cycle' => $billingCycle,
            'start_date' => now()->toDateString(),
            'end_date' => $billingCycle === 'yearly' ? now()->addYear()->toDateString() : now()->addMonth()->toDateString(),
            'status' => 'pending_payment',
            'price_paid' => $amount,
        ]);

        $snapResult = $midtrans->createSubscriptionSnapToken($sub, $amount);

        if ($amount === 0) {
            $payment = Payment::find($snapResult['payment_id']);
            if ($payment) {
                $midtrans->simulateSandboxWebhook($payment, 'settlement');
            }
            return [
                'mode' => 'activated_free',
                'subscription' => $sub->fresh(),
                'message' => "Paket {$targetPlan->name} langsung diaktifkan menggunakan sisa kredit langganan.",
            ];
        }

        return [
            'mode' => 'payment_required',
            'subscription' => $sub,
            'payment' => $snapResult,
            'amount' => $amount,
            'message' => "Invoice langganan {$targetPlan->name} siap dibayar melalui Midtrans.",
        ];
    }

    /**
     * Activate vendor subscription upon verified Midtrans webhook settlement.
     */
    public function activateFromPayment(Payment $payment): void
    {
        $sub = $payment->vendorSubscription()->with(['vendor', 'plan'])->first();
        if (!$sub || !$sub->vendor || !$sub->plan) {
            return;
        }

        $vendor = $sub->vendor;
        $plan = $sub->plan;

        VendorSubscription::where('vendor_id', $vendor->id)
            ->where('id', '!=', $sub->id)
            ->whereIn('status', ['active', 'trialing', 'grace_period'])
            ->update(['status' => 'cancelled']);

        $sub->update([
            'status' => 'active',
            'start_date' => now()->toDateString(),
            'end_date' => $sub->billing_cycle === 'yearly' ? now()->addYear()->toDateString() : now()->addMonth()->toDateString(),
            'grace_ends_at' => null,
            'pending_plan_id' => null,
            'price_paid' => $payment->amount,
            'payment_ref' => $payment->transaction_id,
        ]);

        $vendor->update(['commission_rate' => $plan->commission_rate]);
        $this->enforceServiceLimitAfterDowngrade($vendor, $plan);

        $this->notifications->notifyVendor(
            $vendor,
            'subscription_active',
            "Langganan {$plan->name} Aktif!",
            "Pembayaran Rp " . number_format($payment->amount, 0, ',', '.') . " terverifikasi. Komisi Anda kini {$plan->commission_rate}%.",
            route('mitra.langganan')
        );
    }

    /**
     * Business Model Sec 8: Deactivate (never delete) excess active services above plan limit.
     */
    public function enforceServiceLimitAfterDowngrade(Vendor $vendor, SubscriptionPlan $plan): int
    {
        if ($plan->isUnlimitedServices()) {
            return 0;
        }

        $activeServices = ServicePackage::where('vendor_id', $vendor->id)
            ->where('status', 'active')
            ->orderBy('id', 'asc')
            ->get();

        if ($activeServices->count() <= $plan->max_services) {
            return 0;
        }

        $toDeactivate = $activeServices->slice($plan->max_services);
        $count = 0;

        foreach ($toDeactivate as $service) {
            $service->update(['status' => 'inactive']);
            $count++;
        }

        if ($count > 0) {
            $this->notifications->notifyVendor(
                $vendor,
                'service_limit_enforced',
                'Beberapa Layanan Dinonaktifkan Sementara',
                "{$count} layanan dinonaktifkan karena melebihi batas paket {$plan->name} ({$plan->max_services} layanan). Data tetap aman tersimpan.",
                route('mitra.layanan')
            );
        }

        return $count;
    }

    /**
     * Business Model Sec 8 & 10: Scheduled daily check for expiration, 7-day grace period, and auto-downgrade to Free.
     */
    public function processLifecycle(): array
    {
        $today = now()->toDateString();
        $movedToGrace = 0;
        $downgradedToFree = 0;
        $appliedPending = 0;

        $freePlan = SubscriptionPlan::where('slug', 'free')->first();

        // 1. Check expired active or trialing paid subscriptions
        $expiredSubs = VendorSubscription::with(['vendor', 'plan', 'pendingPlan'])
            ->whereIn('status', ['active', 'trialing'])
            ->whereNotNull('end_date')
            ->where('end_date', '<', $today)
            ->get();

        foreach ($expiredSubs as $sub) {
            if ($sub->plan && $sub->plan->slug === 'free' && !$sub->pending_plan_id) {
                continue;
            }

            if ($sub->pending_plan_id && $sub->pendingPlan) {
                $target = $sub->pendingPlan;
                $sub->update(['status' => 'expired']);

                VendorSubscription::create([
                    'vendor_id' => $sub->vendor_id,
                    'subscription_plan_id' => $target->id,
                    'billing_cycle' => 'monthly',
                    'start_date' => $today,
                    'end_date' => $target->price_monthly > 0 ? now()->addMonth()->toDateString() : null,
                    'status' => 'active',
                    'price_paid' => 0,
                ]);

                if ($sub->vendor) {
                    $sub->vendor->update(['commission_rate' => $target->commission_rate]);
                    $this->enforceServiceLimitAfterDowngrade($sub->vendor, $target);
                    $this->notifications->notifyVendor(
                        $sub->vendor,
                        'subscription_changed',
                        "Paket {$target->name} Kini Berlaku",
                        "Sesuai jadwal downgrade, paket {$target->name} telah aktif menggantikan periode sebelumnya.",
                        route('mitra.langganan')
                    );
                }

                $appliedPending++;
                continue;
            }

            $graceUntil = now()->addDays(7);
            $sub->update([
                'status' => 'grace_period',
                'grace_ends_at' => $graceUntil,
            ]);

            if ($sub->vendor) {
                $this->notifications->notifyVendor(
                    $sub->vendor,
                    'subscription_grace',
                    'Masa Tenggang Langganan (7 Hari)',
                    "Paket {$sub->plan?->name} telah berakhir. Perbarui sebelum {$graceUntil->format('d M Y')} agar tidak turun otomatis ke Free.",
                    route('mitra.langganan')
                );
            }

            $movedToGrace++;
        }

        // 2. Check expired grace periods -> auto downgrade to Free
        if ($freePlan) {
            $graceExpired = VendorSubscription::with(['vendor', 'plan'])
                ->where('status', 'grace_period')
                ->whereNotNull('grace_ends_at')
                ->where('grace_ends_at', '<', now())
                ->get();

            foreach ($graceExpired as $sub) {
                $sub->update(['status' => 'expired']);

                VendorSubscription::create([
                    'vendor_id' => $sub->vendor_id,
                    'subscription_plan_id' => $freePlan->id,
                    'billing_cycle' => 'monthly',
                    'start_date' => $today,
                    'end_date' => null,
                    'status' => 'active',
                    'price_paid' => 0,
                ]);

                if ($sub->vendor) {
                    $sub->vendor->update(['commission_rate' => $freePlan->commission_rate]);
                    $this->enforceServiceLimitAfterDowngrade($sub->vendor, $freePlan);
                    $this->notifications->notifyVendor(
                        $sub->vendor,
                        'subscription_downgraded_free',
                        'Langganan Turun ke Paket Free',
                        'Masa tenggang 7 hari telah berakhir. Paket Anda otomatis kembali ke Free (komisi 10%).',
                        route('mitra.langganan')
                    );
                }

                $downgradedToFree++;
            }
        }

        return [
            'moved_to_grace' => $movedToGrace,
            'applied_pending' => $appliedPending,
            'downgraded_to_free' => $downgradedToFree,
        ];
    }
}
