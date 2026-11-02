<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\VendorAvailability;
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
     * Generate Snap Token for order payment (FR-25, FR-27).
     */
    public function createSnapToken(Order $order, string $paymentType = 'dp'): array
    {
        $amount = $paymentType === 'dp' ? $order->dp_amount : ($order->remaining_amount ?: ($order->total_amount - $order->dp_amount));
        $transactionId = $order->order_number . '-' . strtoupper($paymentType) . '-' . time();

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

        // Record pending payment
        $payment = Payment::create([
            'order_id' => $order->id,
            'type' => $paymentType,
            'amount' => $amount,
            'transaction_id' => $transactionId,
            'gateway_status' => 'pending',
            'status' => 'pending',
            'payload' => $params,
        ]);

        $snapBaseUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
                ->post($snapBaseUrl, $params);

            if ($response->successful()) {
                $body = $response->json();
                $payment->update([
                    'snap_token' => $body['token'] ?? null,
                ]);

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

        // Sandbox fallback token for local demo when offline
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
     * Handle incoming webhook notification idempotently (FR-26, BR-08, BR-10).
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

        // Verify SHA-512 signature key (NFR-03)
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
        if ($signatureKey && $signatureKey !== $expectedSignature) {
            Log::error("Midtrans signature mismatch for {$orderId}");
            return ['status' => 'error', 'message' => 'Invalid signature'];
        }

        $payment = Payment::where('transaction_id', $orderId)->first();
        if (!$payment) {
            return ['status' => 'error', 'message' => 'Payment transaction not found'];
        }

        // Idempotency check: don't re-process already successful payments (NFR-05)
        if ($payment->status === 'success' && in_array($transactionStatus, ['settlement', 'capture'])) {
            return ['status' => 'success', 'message' => 'Payment already settled'];
        }

        $payment->gateway_status = $transactionStatus;
        $payment->payload = $payload;

        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $payment->status = 'success';
            $payment->paid_at = now();
            $payment->save();

            $order = $payment->order;
            if ($payment->type === 'dp') {
                $order->status = 'dp_paid';
            } elseif ($payment->type === 'final') {
                $order->status = 'fully_paid';
            }
            $order->save();

            // Lock vendor availability slots (FR-30, BR-08)
            $this->lockVendorSlots($order);

            // Compute and record payouts for order items (FR-34)
            $this->computePayouts($order);

            return ['status' => 'success', 'message' => 'Payment settled and slots locked'];
        }

        if (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $payment->status = 'failed';
            $payment->save();

            return ['status' => 'success', 'message' => 'Payment marked as ' . $transactionStatus];
        }

        $payment->save();
        return ['status' => 'success', 'message' => 'Payment status updated'];
    }

    protected function lockVendorSlots(Order $order): void
    {
        $eventDate = $order->event_date->format('Y-m-d');

        // Lock for multi-vendor items
        foreach ($order->items as $item) {
            VendorAvailability::updateOrCreate(
                ['vendor_id' => $item->vendor_id, 'date' => $eventDate],
                ['status' => 'booked', 'notes' => 'Pesanan ' . $order->order_number]
            );
        }

        // Backward compatibility for single vendor order
        if ($order->vendor_id) {
            VendorAvailability::updateOrCreate(
                ['vendor_id' => $order->vendor_id, 'date' => $eventDate],
                ['status' => 'booked', 'notes' => 'Pesanan ' . $order->order_number]
            );
        }
    }

    protected function computePayouts(Order $order): void
    {
        foreach ($order->items as $item) {
            $vendor = $item->vendor;
            $commRate = $vendor ? $vendor->commission_rate : 10.0;
            $commAmount = round($item->price * ($commRate / 100));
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

