<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->unsignedBigInteger('price_monthly')->default(0)->after('price');
            $table->unsignedBigInteger('price_yearly')->default(0)->after('price_monthly');
            $table->unsignedInteger('max_services')->nullable()->after('service_limit');
            $table->unsignedInteger('max_images_per_service')->default(3)->after('max_services');
            $table->unsignedInteger('max_staff')->default(1)->after('max_images_per_service');
            $table->unsignedTinyInteger('catalog_priority')->default(1)->after('commission_rate');
            $table->string('badge_label')->nullable()->after('catalog_priority');
            $table->unsignedInteger('trial_days')->default(0)->after('badge_label');
            $table->boolean('has_csv_export')->default(false)->after('trial_days');
            $table->string('support_level')->default('Dokumentasi')->after('has_csv_export');
        });

        Schema::table('vendor_subscriptions', function (Blueprint $table) {
            $table->string('billing_cycle')->default('monthly')->after('subscription_plan_id');
            $table->timestamp('trial_ends_at')->nullable()->after('end_date');
            $table->timestamp('grace_ends_at')->nullable()->after('trial_ends_at');
            $table->foreignId('pending_plan_id')->nullable()->after('grace_ends_at')->constrained('subscription_plans')->nullOnDelete();
            $table->string('payment_ref')->nullable()->after('price_paid');
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->text('document_notes')->nullable()->after('address');
            $table->string('document_url')->nullable()->after('document_notes');
            $table->text('rejection_reason')->nullable()->after('status');
            $table->boolean('has_used_trial')->default(false)->after('commission_rate');
            $table->string('bank_name')->nullable()->after('has_used_trial');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_account_holder')->nullable()->after('bank_account_number');
        });

        Schema::table('service_packages', function (Blueprint $table) {
            $table->json('images')->nullable()->after('features');
            $table->json('themes')->nullable()->after('images');
            $table->string('city')->nullable()->after('themes');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->after('status');
            $table->date('final_payment_due_at')->nullable()->after('expires_at');
            $table->timestamp('cancelled_at')->nullable()->after('final_payment_due_at');
            $table->text('cancellation_reason')->nullable()->after('cancelled_at');
            $table->string('refund_status')->nullable()->after('cancellation_reason');
            $table->text('refund_notes')->nullable()->after('refund_status');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('commission_rate', 5, 2)->default(10.00)->after('price');
            $table->timestamp('completed_at')->nullable()->after('rejection_reason');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->nullable()->change();
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreignId('vendor_subscription_id')->nullable()->after('order_id')->constrained('vendor_subscriptions')->nullOnDelete();
        });

        Schema::table('payouts', function (Blueprint $table) {
            $table->string('transfer_reference')->nullable()->after('paid_at');
            $table->foreignId('paid_by')->nullable()->after('transfer_reference')->constrained('users')->nullOnDelete();
        });

        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type');
            $table->string('title');
            $table->text('message');
            $table->string('action_url')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');

        Schema::table('payouts', function (Blueprint $table) {
            $table->dropForeign(['paid_by']);
            $table->dropColumn(['transfer_reference', 'paid_by']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['vendor_subscription_id']);
            $table->dropForeign(['order_id']);
            $table->dropColumn('vendor_subscription_id');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->nullable(false)->change();
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['commission_rate', 'completed_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['expires_at', 'final_payment_due_at', 'cancelled_at', 'cancellation_reason', 'refund_status', 'refund_notes']);
        });

        Schema::table('service_packages', function (Blueprint $table) {
            $table->dropColumn(['images', 'themes', 'city']);
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['document_notes', 'document_url', 'rejection_reason', 'has_used_trial', 'bank_name', 'bank_account_number', 'bank_account_holder']);
        });

        Schema::table('vendor_subscriptions', function (Blueprint $table) {
            $table->dropForeign(['pending_plan_id']);
            $table->dropColumn(['billing_cycle', 'trial_ends_at', 'grace_ends_at', 'pending_plan_id', 'payment_ref']);
        });

        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->dropColumn(['price_monthly', 'price_yearly', 'max_services', 'max_images_per_service', 'max_staff', 'catalog_priority', 'badge_label', 'trial_days', 'has_csv_export', 'support_level']);
        });
    }
};
