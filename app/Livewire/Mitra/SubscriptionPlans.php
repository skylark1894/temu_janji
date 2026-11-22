<?php

namespace App\Livewire\Mitra;

use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\Vendor;
use App\Services\MidtransService;
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SubscriptionPlans extends Component
{
    public $vendorId;
    public $billingCycle = 'monthly'; // monthly, yearly (10x monthly)
    public $activePlanSlug = 'free';
    public $successMessage = null;
    public $errorMessage = null;
    public $activeFaq = null;

    // Interactive Break-Even Sales Simulator (Business Model Sec 5)
    public $simulatedMonthlySales = 10000000;

    // Midtrans Subscription Sandbox Modal (FR-33)
    public $paymentModalOpen = false;
    public $pendingPaymentId = null;
    public $pendingAmount = 0;
    public $pendingPlanName = '';

    public function mount()
    {
        $vendor = $this->resolveVendor();
        $this->vendorId = $vendor?->id;
        if ($vendor) {
            $this->activePlanSlug = $vendor->effectivePlan()?->slug ?? 'free';
        }
    }

    protected function resolveVendor(): ?Vendor
    {
        $user = Auth::user();
        return $user?->vendor ?? ($this->vendorId ? Vendor::find($this->vendorId) : ($user?->isAdmin() ? Vendor::first() : null));
    }

    public function toggleBilling($cycle)
    {
        $this->billingCycle = $cycle;
    }

    public function toggleFaq($index)
    {
        $this->activeFaq = ($this->activeFaq === $index) ? null : $index;
    }

    public function startTrial($slug, SubscriptionService $subService)
    {
        $this->resetAlerts();
        $vendor = $this->resolveVendor();
        $plan = SubscriptionPlan::where('slug', $slug)->firstOrFail();

        $res = $subService->startTrial($vendor, $plan, $this->billingCycle);
        if (!$res['success']) {
            $this->errorMessage = $res['message'];
            return;
        }

        $this->activePlanSlug = $plan->slug;
        $this->successMessage = $res['message'];
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function choosePlan($slug, SubscriptionService $subService, MidtransService $midtrans)
    {
        $this->resetAlerts();
        $vendor = $this->resolveVendor();
        $plan = SubscriptionPlan::where('slug', $slug)->firstOrFail();

        $result = $subService->changePlan($vendor, $plan, $this->billingCycle, $midtrans);

        if ($result['mode'] === 'payment_required') {
            $this->pendingPaymentId = $result['payment']['payment_id'];
            $this->pendingAmount = $result['amount'];
            $this->pendingPlanName = $plan->name;
            $this->paymentModalOpen = true;
            return;
        }

        $this->activePlanSlug = $vendor->fresh()->effectivePlan()?->slug ?? $plan->slug;
        $this->successMessage = $result['message'];
        $this->dispatch('toast', message: $this->successMessage);
    }

    public function simulateSubscriptionPayment(MidtransService $midtrans)
    {
        if (!$this->pendingPaymentId) {
            return;
        }
        $payment = Payment::find($this->pendingPaymentId);
        if ($payment) {
            $midtrans->simulateSandboxWebhook($payment, 'settlement');
            $vendor = $this->resolveVendor();
            $this->activePlanSlug = $vendor?->fresh()?->effectivePlan()?->slug ?? $this->activePlanSlug;
            $this->paymentModalOpen = false;
            $this->pendingPaymentId = null;
            $this->successMessage = "Pembayaran paket {$this->pendingPlanName} terverifikasi! Tarif komisi & fitur Anda langsung aktif.";
            $this->dispatch('toast', message: $this->successMessage);
        }
    }

    public function closePaymentModal()
    {
        $this->paymentModalOpen = false;
        $this->pendingPaymentId = null;
    }

    protected function resetAlerts()
    {
        $this->successMessage = null;
        $this->errorMessage = null;
    }

    public function render()
    {
        $vendor = $this->resolveVendor();
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('catalog_priority')->get();
        $activeSub = $vendor?->activeSubscription()->with(['plan', 'pendingPlan'])->first();
        $this->activePlanSlug = $vendor?->effectivePlan()?->slug ?? 'free';

        return view('livewire.mitra.subscription-plans', [
            'vendor' => $vendor,
            'plans' => $plans,
            'activeSub' => $activeSub,
        ])->layout('components.layouts.mitra', [
            'title' => 'Paket Langganan Mitra - Temu Janji'
        ]);
    }
}
