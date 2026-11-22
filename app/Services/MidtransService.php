<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\VendorAvailability;
use App\Models\VendorSubscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key', 'SB-Mid-server-demo');
        $this->clientKey = config('services.midtrans.client_key', 'SB-Mid-client-demo');
        $this->isProduction = config('services.midtrans.is_production', false);
    }

    /**
     * Generate Snap Token for order DP or final payment (FR-25, FR-27, FR-28).
     */
    public function createSnapToken(Order $order, string $paymentType = 'dp'): array
    {
        $amount = $paymentType === 'dp'
            ? $order->dp_amount
            : ($order->remaining_amount ?: ($order->total_amount - $order->dp_amount));

        $transactionId = $order->order_number . '-' . strtoupper($paymentType) . '-' . time() . '-' . rand(10, 99);

        $params = [
            'transaction_details' => [
                'order_id' => $transactionId,
                'gross_amount' => (int) $amount,
            ],
            'customer_details' => [
                'first_name' => $order->groom_name,
                'last_name' => '& ' . $order->bride_name,
                'email' => $order->email,
                'phone' => $order->phone,
            ],
            'item_details' => [
                [
                    'id' => 'TJ-' . $paymentType,
                    'price' => (int) $amount,
                    'quantity' => 1,
                    'name' => 'Pembayaran ' . strtoupper($paymentType) . ' ' . $order->order_number,
                ]
            ],
        ];

        $payment = Payment::create([
            'order_id' => $order->id,
            'type' => $paymentType,
            'amount' => (int) $amount,
            'transaction_id' => $transactionId,
            'gateway_status' => 'pending',
            'status' => 'pending',
            'payload' => $params,
        ]);

        return $this->requestSnapOrMock($payment, $params, $transactionId);
    }

    /**
     * Generate Snap Token for Vendor SaaS Subscription payment (FR-33, Business Model Sec 8).
     */
    public function createSubscriptionSnapToken(VendorSubscription $subscription, int $amount): array
    {
        $subscription->loadMissing(['vendor.user', 'plan']);
        $vendor = $subscription->vendor;
        $plan = $subscription->plan;
        $transactionId = 'SUB-' . $subscription->id . '-' . time() . '-' . rand(10, 99);

        $params = [
            'transaction_details' => [
                'order_id' => $transactionId,
                'gross_amount' => (int) $amount,
            ],
            'customer_details' => [
                'first_name' => $vendor?->name ?? 'Vendor Temu Janji',
                'email' => $vendor?->user?->email ?? 'vendor@temujanji.com',
                'phone' => $vendor?->user?->phone ?? '081234567890',
            ],
            'item_details' => [
                [
                    'id' => 'PLAN-' . ($plan?->slug ?? 'pro'),
                    'price' => (int) $amount,
                    'quantity' => 1,
                    'name' => 'Langganan ' . ($plan?->name ?? 'Pro') . ' (' . strtoupper($subscription->billing_cycle) . ')',
                ]
            ],
        ];

        $payment = Payment::create([
            'order_id' => null,
            'vendor_subscription_id' => $subscription->id,
            'type' => 'subscription',
            'amount' => (int) $amount,
            'transaction_id' => $transactionId,
            'gateway_status' => 'pending',
            'status' => 'pending',
            'payload' => $params,
        ]);

        return $this->requestSnapOrMock($payment, $params, $transactionId);
    }

    protected function requestSnapOrMock(Payment $payment, array $params, string $transactionId): array
    {
        $snapBaseUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        if (!app()->environment('testing')) {
            try {
                $response = Http::timeout(5)
                    ->withBasicAuth($this->serverKey, '')
                    ->withHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
                    ->post($snapBaseUrl, $params);

                if ($response->successful()) {
                    $body = $response->json();
                    $payment->update(['snap_token' => $body['token'] ?? null]);

                    return [
                        'success' => true,
                        'token' => $body['token'] ?? null,
                        'redirect_url' => $body['redirect_url'] ?? null,
                        'payment_id' => $payment->id,
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Midtrans Snap API Call Error: ' . $e->getMessage());
            }
        }

        $mockToken = 'SNAP-SANDBOX-' . md5($transactionId);
        $payment->update(['snap_token' => $mockToken]);

        return [
            'success' => true,
            'token' => $mockToken,
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . $mockToken,
            'payment_id' => $payment->id,
            'is_mock' => true,
        ];
    }

    /**
     * Simulate a valid signed Midtrans sandbox webhook notification.
     */
    public function simulateSandboxWebhook(Payment $payment, string $transactionStatus = 'settlement'): array
    {
        $statusCode = $transactionStatus === 'settlement' ? '200' : '202';
        $grossAmount = (string) $payment->amount;
        $signature = hash('sha512', $payment->transaction_id . $statusCode . $grossAmount . $this->serverKey);

        return $this->handleNotification([
            'order_id' => $payment->transaction_id,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_status' => $transactionStatus,
            'payment_type' => 'bank_transfer',
        ]);
    }

    /**
     * Handle incoming webhook notification idempotently with strict SHA-512 verification (FR-26, NFR-03, NFR-05).
     */
    public function handleNotification(array $payload): array
    {
        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $signatureKey = $payload['signature_key'] ?? '';
        $transactionStatus = $payload['transaction_status'] ?? '';

        if (!$orderId) {
            return ['status' => 'error', 'message' => 'Missing order_id'];
        }

        // Strict SHA-512 signature check (FR-26, NFR-03)
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
        if (!$signatureKey || !hash_equals($expectedSignature, (string) $signatureKey)) {
            Log::error("Midtrans signature mismatch for {$orderId}");
            return ['status' => 'error', 'message' => 'Invalid signature'];
        }

        $payment = Payment::where('transaction_id', $orderId)->first();
        if (!$payment) {
            return ['status' => 'error', 'message' => 'Payment transaction not found'];
        }

        // Idempotency check (NFR-05)
        if ($payment->status === 'success' && in_array($transactionStatus, ['settlement', 'capture'])) {
            return ['status' => 'success', 'message' => 'Payment already settled'];
        }

        $payment->gateway_status = $transactionStatus;
        if (!empty($payload['payment_type'])) {
            $payment->payment_type = $payload['payment_type'];
        }
        $payment->payload = $payload;

        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $payment->status = 'success';
            $payment->paid_at = now();
            $payment->save();

            // Handle vendor subscription payment (FR-33)
            if ($payment->type === 'subscription') {
                app(SubscriptionService::class)->activateFromPayment($payment);
                return ['status' => 'success', 'message' => 'Subscription payment settled and activated'];
            }

            $order = $payment->order()->with(['items.vendor.user', 'user'])->first();
            if (!$order) {
                return ['status' => 'success', 'message' => 'Payment settled'];
            }

            $notifications = app(NotificationService::class);

            if ($payment->type === 'dp') {
                $order->status = 'dp_paid';
                $order->save();

                // Lock vendor slots immediately upon DP success (FR-30, BR-08)
                $this->lockVendorSlots($order);

                $notifications->notify(
                    $order->user,
                    'dp_paid',
                    "Pembayaran DP #{$order->order_number} Berhasil",
                    "Slot tanggal {$order->event_date->format('d M Y')} resmi terkunci. Pelunasan jatuh tempo {$order->final_payment_due_at?->format('d M Y')}.",
                    route('customer.orders')
                );

                foreach ($order->items as $item) {
                    $notifications->notifyVendor(
                        $item->vendor,
                        'dp_paid',
                        "DP Terverifikasi (#{$order->order_number})",
                        "DP pengantin {$order->couple_name} terkonfirmasi. Tanggal {$order->event_date->format('d M Y')} dikunci.",
                        route('mitra.pesanan')
                    );
                }

                return ['status' => 'success', 'message' => 'DP payment settled and slots locked'];
            }

            if ($payment->type === 'final') {
                $order->status = 'fully_paid';
                $order->save();

                $this->lockVendorSlots($order);
                // Commission and payout recognized strictly on full payment (FR-34, BM Sec 4.1)
                $this->computePayouts($order);

                $notifications->notify(
                    $order->user,
                    'fully_paid',
                    "Pelunasan #{$order->order_number} Berhasil!",
                    "Pembayaran pesanan Anda telah lunas 100%.",
                    route('customer.orders')
                );

                foreach ($order->items as $item) {
                    $notifications->notifyVendor(
                        $item->vendor,
                        'fully_paid',
                        "Pelunasan Diterima (#{$order->order_number})",
                        "Pesanan {$order->couple_name} telah lunas. Komisi & pendapatan bersih dicatat pada modul Pendapatan.",
                        route('mitra.pendapatan')
                    );
                }

                return ['status' => 'success', 'message' => 'Final payment settled and payouts computed'];
            }

            return ['status' => 'success', 'message' => 'Payment settled'];
        }

        if (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $payment->status = $transactionStatus === 'expire' ? 'expired' : 'failed';
            $payment->save();

            if ($payment->order && $payment->order->user) {
                app(NotificationService::class)->notify(
                    $payment->order->user,
                    'payment_failed',
                    "Pembayaran {$transactionStatus} (#{$payment->order->order_number})",
                    "Transaksi pembayaran berstatus {$transactionStatus}. Anda dapat mengulangi transaksi pembayaran dari halaman Pesanan Saya.",
                    route('customer.orders')
                );
            }

            return ['status' => 'success', 'message' => 'Payment marked as ' . $transactionStatus];
        }

        $payment->save();
        return ['status' => 'success', 'message' => 'Payment status updated'];
    }

    protected function lockVendorSlots(Order $order): void
    {
        $eventDate = $order->event_date->format('Y-m-d');

        foreach ($order->items as $item) {
            if ($item->status === 'rejected' || $item->status === 'cancelled') {
                continue;
            }
            VendorAvailability::updateOrCreate(
                ['vendor_id' => $item->vendor_id, 'date' => $eventDate],
                ['status' => 'booked', 'notes' => 'Pesanan ' . $order->order_number]
            );
        }

        if ($order->vendor_id) {
            VendorAvailability::updateOrCreate(
                ['vendor_id' => $order->vendor_id, 'date' => $eventDate],
                ['status' => 'booked', 'notes' => 'Pesanan ' . $order->order_number]
            );
        }
    }

    /**
     * FR-34 / Business Model Sec 4.1: Compute commission & net payout using locked order_item commission_rate.
     */
    protected function computePayouts(Order $order): void
    {
        $items = $order->items()->whereNotIn('status', ['rejected', 'cancelled'])->get();

        foreach ($items as $item) {
            $commRate = (float) ($item->commission_rate ?? $item->vendor?->effectiveCommissionRate() ?? 10.0);
            $commAmount = (int) round($item->price * ($commRate / 100));
            $netAmount = $item->price - $commAmount;

            Payout::updateOrCreate(
                ['order_item_id' => $item->id],
                [
                    'vendor_id' => $item->vendor_id,
                    'gross_amount' => $item->price,
                    'commission_rate' => $commRate,
                    'commission_amount' => $commAmount,
                    'net_amount' => $netAmount,
                    'status' => 'pending',
                ]
            );
        }
    }
}
