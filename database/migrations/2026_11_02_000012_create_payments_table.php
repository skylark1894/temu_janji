<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('type')->default('dp'); // dp, final, subscription
            $table->unsignedBigInteger('amount');
            $table->string('payment_type')->nullable(); // bank_transfer, qris, gopay, cstore, etc.
            $table->string('snap_token')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('gateway_status')->default('pending'); // pending, settlement, capture, expire, cancel, deny
            $table->string('status')->default('pending'); // pending, success, failed, expired
            $table->timestamp('paid_at')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

