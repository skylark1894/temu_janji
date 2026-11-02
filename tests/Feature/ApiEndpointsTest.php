<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vendor;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    public function test_can_list_categories(): void
    {
        $response = $this->getJson('/api/v1/categories');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => ['id', 'name', 'slug', 'is_required', 'min_budget_percent', 'max_budget_percent'],
                ],
            ]);
    }

    public function test_can_generate_recommendation_packages(): void
    {
        $response = $this->postJson('/api/v1/recommendations/generate', [
            'budget' => 150000000,
            'guest_count' => 400,
            'city' => 'Bandung',
            'save' => true,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'success',
                    'budget',
                    'packages' => [
                        'hemat' => ['total_price', 'remaining_budget', 'items'],
                        'rekomendasi' => ['total_price', 'remaining_budget', 'items'],
                        'premium' => ['total_price', 'remaining_budget', 'items'],
                    ],
                ],
            ]);
    }

    public function test_recommendation_fails_if_budget_too_low(): void
    {
        $response = $this->postJson('/api/v1/recommendations/generate', [
            'budget' => 15000000, // Rp 15 Juta is too low for all required categories
            'guest_count' => 300,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
            ]);
    }

    public function test_can_create_snap_token(): void
    {
        $order = Order::first();

        $response = $this->postJson('/api/v1/payments/snap-token', [
            'order_id' => $order->id,
            'type' => 'dp',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => ['success', 'token'],
            ]);
    }

    public function test_midtrans_webhook_signature_check(): void
    {
        $order = Order::first();
        $serverKey = config('services.midtrans.server_key', 'SB-Mid-server-demo');
        $transactionId = $order->order_number . '-DP-' . time();
        $grossAmount = '39495000';
        $statusCode = '200';

        Payment::create([
            'order_id' => $order->id,
            'type' => 'dp',
            'amount' => 39495000,
            'transaction_id' => $transactionId,
            'status' => 'pending',
        ]);

        $validSignature = hash('sha512', $transactionId . $statusCode . $grossAmount . $serverKey);

        $response = $this->postJson('/api/v1/payments/midtrans-webhook', [
            'order_id' => $transactionId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $validSignature,
            'transaction_status' => 'settlement',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);
    }
}

