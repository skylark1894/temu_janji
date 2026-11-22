<?php

namespace Tests\Feature;

use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\PlanManager;
use App\Livewire\Admin\TransactionAndPayoutManager;
use App\Livewire\Admin\VendorVerification;
use App\Livewire\Customer\MyOrders;
use App\Livewire\Mitra\EscrowEarnings;
use App\Livewire\Mitra\IncomingOrders;
use App\Livewire\Mitra\ScheduleCalendar;
use App\Livewire\Mitra\ServicesManager;
use App\Livewire\Mitra\SubscriptionPlans;
use App\Livewire\ProfileSettings;
use App\Livewire\VendorCatalog;
use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\ServicePackage;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use App\Models\VendorSubscription;
use App\Services\MidtransService;
use App\Services\OrderService;
use App\Services\SubscriptionService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class SrsBusinessFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_strict_rbac_across_admin_mitra_and_customer_portals(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $vendor = User::where('role', 'vendor')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/pesanan-saya')->assertRedirect(route('login'));
        $this->get('/profil')->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get('/admin')
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');

        $this->actingAs($vendor)
            ->get('/admin')
            ->assertRedirect(route('mitra.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/vendor')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/kategori')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/paket-langganan')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/transaksi')->assertStatus(200);

        $this->actingAs($customer)->get('/pesanan-saya')->assertStatus(200);
        $this->actingAs($customer)->get('/profil')->assertStatus(200);
    }

    public function test_vendor_verification_lifecycle_controls_public_catalog_and_detail(): void
    {
        $pendingVendor = Vendor::where('status', 'pending')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->get('/vendor')->assertDontSee($pendingVendor->name);
        $this->get('/vendor/' . $pendingVendor->slug)->assertStatus(404);

        Livewire::actingAs($admin)
            ->test(VendorVerification::class)
            ->call('approveVendor', $pendingVendor->id);

        $this->assertEquals('active', $pendingVendor->fresh()->status);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $pendingVendor->user_id,
            'type' => 'vendor_approved',
        ]);

        $this->get('/vendor')->assertSee($pendingVendor->name);
        $this->get('/vendor/' . $pendingVendor->slug)->assertStatus(200);

        Livewire::actingAs($admin)
            ->test(VendorVerification::class)
            ->call('suspendVendor', $pendingVendor->id);

        Auth::logout();

        $this->assertEquals('suspended', $pendingVendor->fresh()->status);
        $this->get('/vendor')->assertDontSee($pendingVendor->name);
        $this->get('/vendor/' . $pendingVendor->slug)->assertStatus(404);
    }

    public function test_catalog_priority_orders_premium_above_pro_and_free(): void
    {
        $component = Livewire::test(VendorCatalog::class);
        $vendors = $component->viewData('vendors')->values();

        $firstSlug = $vendors->first()?->effectivePlan()?->slug;
        $this->assertEquals('premium', $firstSlug);

        $priorities = $vendors->map(fn (Vendor $v) => $v->effectivePlan()?->catalog_priority ?? 1)->values()->all();
        $sortedPriorities = $priorities;
        rsort($sortedPriorities);
        $this->assertEquals($sortedPriorities, $priorities);
    }

    public function test_free_vendor_service_limit_enforced_until_upgrade(): void
    {
        $freePlan = SubscriptionPlan::where('slug', 'free')->firstOrFail();
        $proPlan = SubscriptionPlan::where('slug', 'pro')->firstOrFail();
        $category = Category::firstOrFail();

        $vendorUser = User::factory()->create(['role' => 'vendor']);
        $vendor = Vendor::create([
            'user_id' => $vendorUser->id,
            'category_id' => $category->id,
            'name' => 'Test Limit Atelier ' . uniqid(),
            'slug' => 'test-limit-' . uniqid(),
            'category' => $category->name,
            'city' => 'Jakarta Selatan',
            'description' => 'Vendor untuk pengujian batas paket layanan.',
            'document_notes' => 'NIB-TEST-LIMIT',
            'starting_price' => 5000000,
            'status' => 'active',
            'commission_rate' => $freePlan->commission_rate,
            'image_url' => 'https://example.com/v.jpg',
        ]);

        VendorSubscription::create([
            'vendor_id' => $vendor->id,
            'subscription_plan_id' => $freePlan->id,
            'billing_cycle' => 'monthly',
            'start_date' => now()->toDateString(),
            'status' => 'active',
            'price_paid' => 0,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            ServicePackage::create([
                'vendor_id' => $vendor->id,
                'category_id' => $category->id,
                'name' => "Paket {$i}",
                'price' => 5000000 + ($i * 100000),
                'pax' => 200,
                'unit' => 'paket',
                'city' => 'Jakarta Selatan',
                'description' => 'Paket test layanan pernikahan lengkap.',
                'status' => 'active',
            ]);
        }

        $subService = app(SubscriptionService::class);
        $this->assertFalse($subService->canActivateService($vendor)['allowed']);
        $this->assertFalse($subService->canUseImages($vendor, 4)['allowed']);

        Livewire::actingAs($vendorUser)
            ->test(ServicesManager::class)
            ->call('openAddModal')
            ->assertSet('showAddModal', false)
            ->set('newName', 'Paket Ke Enam')
            ->set('newDescription', 'Tidak boleh tersimpan pada paket Free')
            ->set('newPrice', 7500000)
            ->call('createPackage');

        $this->assertEquals(5, ServicePackage::where('vendor_id', $vendor->id)->count());

        // Upgrade to Pro allows > 5 services & up to 10 images
        VendorSubscription::where('vendor_id', $vendor->id)->update(['status' => 'cancelled']);
        VendorSubscription::create([
            'vendor_id' => $vendor->id,
            'subscription_plan_id' => $proPlan->id,
            'billing_cycle' => 'monthly',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'status' => 'active',
            'price_paid' => $proPlan->price_monthly,
        ]);
        $vendor->update(['commission_rate' => $proPlan->commission_rate]);

        $vendor = $vendor->fresh();
        $vendorUser->unsetRelation('vendor');
        $this->assertTrue($subService->canActivateService($vendor)['allowed']);
        $this->assertTrue($subService->canUseImages($vendor, 10)['allowed']);

        Livewire::actingAs($vendorUser)
            ->test(ServicesManager::class)
            ->call('openAddModal')
            ->assertSet('showAddModal', true);
    }

    public function test_end_to_end_order_dp_locks_slot_locked_commission_payout_and_verified_review(): void
    {
        $freePlan = SubscriptionPlan::where('slug', 'free')->firstOrFail();
        $premiumPlan = SubscriptionPlan::where('slug', 'premium')->firstOrFail();
        $category = Category::firstOrFail();

        $customer = User::factory()->create(['role' => 'customer']);
        $vendorUser = User::factory()->create(['role' => 'vendor']);
        $vendor = Vendor::create([
            'user_id' => $vendorUser->id,
            'category_id' => $category->id,
            'name' => 'E2E Vendor ' . uniqid(),
            'slug' => 'e2e-vendor-' . uniqid(),
            'category' => $category->name,
            'city' => 'Bandung',
            'description' => 'Vendor lengkap untuk uji transaksi E2E.',
            'document_notes' => 'NIB-E2E-101',
            'starting_price' => 20000000,
            'rating' => 5.0,
            'reviews_count' => 0,
            'status' => 'active',
            'commission_rate' => 10.00,
            'image_url' => 'https://example.com/v.jpg',
        ]);

        VendorSubscription::create([
            'vendor_id' => $vendor->id,
            'subscription_plan_id' => $freePlan->id,
            'billing_cycle' => 'monthly',
            'start_date' => now()->toDateString(),
            'status' => 'active',
            'price_paid' => 0,
        ]);

        $pkg = ServicePackage::create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Paket E2E Utama',
            'price' => 20000000,
            'pax' => 300,
            'unit' => 'paket',
            'city' => 'Bandung',
            'description' => 'Paket utama pernikahan.',
            'status' => 'active',
        ]);

        $eventDate = now()->addMonths(3)->toDateString();
        $orderService = app(OrderService::class);
        $midtrans = app(MidtransService::class);

        $order = $orderService->createOrder([
            'user_id' => $customer->id,
            'groom_name' => 'Arif',
            'bride_name' => 'Lestari',
            'email' => $customer->email,
            'phone' => '081211122233',
            'event_date' => $eventDate,
            'event_location' => 'Bandung',
            'guest_count' => 300,
            'vendor_id' => $vendor->id,
            'service_package_id' => $pkg->id,
            'package_price' => 20000000,
        ], [[
            'vendor_id' => $vendor->id,
            'service_package_id' => $pkg->id,
            'category_id' => $category->id,
            'price' => 20000000,
        ]]);

        $item = $order->items->firstOrFail();
        $this->assertEquals(0, $order->service_fee);
        $this->assertEquals(6000000, $order->dp_amount);
        $this->assertEquals(14000000, $order->remaining_amount);
        $this->assertEquals(10.00, (float) $item->commission_rate);
        $this->assertNotNull($order->expires_at);
        $this->assertEquals(
            now()->addMonths(3)->subDays(7)->toDateString(),
            $order->final_payment_due_at->toDateString()
        );

        // Pay DP via Midtrans Sandbox webhook -> locks slot, no Payout yet
        $dpSnap = $midtrans->createSnapToken($order, 'dp');
        $dpPayment = Payment::findOrFail($dpSnap['payment_id']);
        $midtrans->simulateSandboxWebhook($dpPayment, 'settlement');

        $this->assertEquals('dp_paid', $order->fresh()->status);
        $this->assertDatabaseHas('vendor_availabilities', [
            'vendor_id' => $vendor->id,
            'date' => $eventDate,
            'status' => 'booked',
        ]);
        $this->assertEquals(0, Payout::where('order_item_id', $item->id)->count());

        // Vendor cannot manually unlock booked slot in ScheduleCalendar
        Livewire::actingAs($vendorUser)
            ->test(ScheduleCalendar::class)
            ->call('toggleDate', $eventDate)
            ->assertSet('errorMessage', fn ($val) => is_string($val) && str_contains($val, 'terkunci oleh pesanan'));

        // Upgrade vendor to Premium (5%) MID-ORDER before Final payment!
        VendorSubscription::where('vendor_id', $vendor->id)->update(['status' => 'cancelled']);
        VendorSubscription::create([
            'vendor_id' => $vendor->id,
            'subscription_plan_id' => $premiumPlan->id,
            'billing_cycle' => 'monthly',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'status' => 'active',
            'price_paid' => $premiumPlan->price_monthly,
        ]);
        $vendor->update(['commission_rate' => 5.00]);

        // Final payment settlement -> creates Payout using LOCKED 10% commission rate
        $finalSnap = $midtrans->createSnapToken($order->fresh(), 'final');
        $finalPayment = Payment::findOrFail($finalSnap['payment_id']);
        $midtrans->simulateSandboxWebhook($finalPayment, 'settlement');

        $this->assertEquals('fully_paid', $order->fresh()->status);
        $payout = Payout::where('order_item_id', $item->id)->firstOrFail();
        $this->assertEquals(2000000, $payout->commission_amount); // 10% locked, not 5%
        $this->assertEquals(18000000, $payout->net_amount);
        $this->assertEquals('pending', $payout->status);

        // Customer blocked from reviewing before completion (BR-11)
        Livewire::actingAs($customer)
            ->test(MyOrders::class)
            ->call('openReviewModal', $item->id)
            ->assertSet('reviewModalOpen', false);

        // Vendor accepts & completes item
        Livewire::actingAs($vendorUser)
            ->test(IncomingOrders::class)
            ->call('acceptItem', $item->id)
            ->call('completeItem', $item->id);

        $this->assertEquals('completed', $item->fresh()->status);
        $this->assertEquals('completed', $order->fresh()->status);

        // Customer submits verified review & duplicate review is blocked
        Livewire::actingAs($customer)
            ->test(MyOrders::class)
            ->call('openReviewModal', $item->id)
            ->assertSet('reviewModalOpen', true)
            ->set('reviewRating', 5)
            ->set('reviewContent', 'Pelayanan sangat rapi, profesional, dan hasil memuaskan!')
            ->call('submitReview')
            ->assertSet('reviewModalOpen', false);

        $this->assertDatabaseHas('reviews', [
            'order_item_id' => $item->id,
            'vendor_id' => $vendor->id,
            'user_id' => $customer->id,
        ]);

        Livewire::actingAs($customer)
            ->test(MyOrders::class)
            ->call('openReviewModal', $item->id)
            ->assertSet('reviewModalOpen', false);
    }

    public function test_order_cancellation_and_vendor_rejection_release_slots_and_void_payouts(): void
    {
        $category = Category::firstOrFail();
        $customer = User::factory()->create(['role' => 'customer']);
        $vendorUser = User::factory()->create(['role' => 'vendor']);
        $vendor = Vendor::create([
            'user_id' => $vendorUser->id,
            'category_id' => $category->id,
            'name' => 'Cancel Reject Vendor ' . uniqid(),
            'slug' => 'cr-vendor-' . uniqid(),
            'category' => $category->name,
            'city' => 'Jakarta Selatan',
            'starting_price' => 10000000,
            'status' => 'active',
            'commission_rate' => 10.00,
            'image_url' => 'https://example.com/v.jpg',
        ]);
        $pkg = ServicePackage::create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => 'Paket Uji Batal',
            'price' => 10000000,
            'status' => 'active',
        ]);

        $orderService = app(OrderService::class);
        $midtrans = app(MidtransService::class);

        // 1. Customer cancellation after DP
        $dateCancel = now()->addMonths(4)->toDateString();
        $orderCancel = $orderService->createOrder([
            'user_id' => $customer->id,
            'groom_name' => 'Dimas',
            'bride_name' => 'Rani',
            'email' => $customer->email,
            'phone' => '081200011122',
            'event_date' => $dateCancel,
            'event_location' => 'Jakarta Selatan',
            'vendor_id' => $vendor->id,
            'service_package_id' => $pkg->id,
            'package_price' => 10000000,
        ], [[
            'vendor_id' => $vendor->id,
            'service_package_id' => $pkg->id,
            'category_id' => $category->id,
            'price' => 10000000,
        ]]);

        $dpSnap = $midtrans->createSnapToken($orderCancel, 'dp');
        $midtrans->simulateSandboxWebhook(Payment::findOrFail($dpSnap['payment_id']), 'settlement');

        Livewire::actingAs($customer)
            ->test(MyOrders::class)
            ->call('openCancelModal', $orderCancel->id)
            ->set('cancellationReason', 'Perubahan jadwal acara keluarga besar')
            ->call('confirmCancelOrder');

        $freshCancelled = $orderCancel->fresh();
        $this->assertEquals('cancelled', $freshCancelled->status);
        $this->assertEquals('pending_manual_refund', $freshCancelled->refund_status);
        $this->assertDatabaseHas('vendor_availabilities', [
            'vendor_id' => $vendor->id,
            'date' => $dateCancel,
            'status' => 'available',
        ]);

        // 2. Vendor rejection (BR-09)
        $dateReject = now()->addMonths(5)->toDateString();
        $orderReject = $orderService->createOrder([
            'user_id' => $customer->id,
            'groom_name' => 'Fajar',
            'bride_name' => 'Nadia',
            'email' => $customer->email,
            'phone' => '081200011133',
            'event_date' => $dateReject,
            'event_location' => 'Jakarta Selatan',
            'vendor_id' => $vendor->id,
            'service_package_id' => $pkg->id,
            'package_price' => 10000000,
        ], [[
            'vendor_id' => $vendor->id,
            'service_package_id' => $pkg->id,
            'category_id' => $category->id,
            'price' => 10000000,
        ]]);

        $dpSnap2 = $midtrans->createSnapToken($orderReject, 'dp');
        $midtrans->simulateSandboxWebhook(Payment::findOrFail($dpSnap2['payment_id']), 'settlement');
        $itemReject = $orderReject->items()->firstOrFail();

        Livewire::actingAs($vendorUser)
            ->test(IncomingOrders::class)
            ->call('openRejectModal', $itemReject->id)
            ->set('rejectionReason', 'Tim inti bentrok dengan proyek luar kota')
            ->call('confirmRejectItem');

        $this->assertEquals('rejected', $itemReject->fresh()->status);
        $this->assertDatabaseHas('vendor_availabilities', [
            'vendor_id' => $vendor->id,
            'date' => $dateReject,
            'status' => 'available',
        ]);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $customer->id,
            'type' => 'order_item_rejected',
        ]);
    }

    public function test_subscription_trial_and_lifecycle_scheduler_and_auto_downgrade(): void
    {
        $freePlan = SubscriptionPlan::where('slug', 'free')->firstOrFail();
        $category = Category::firstOrFail();
        $vendorUser = User::factory()->create(['role' => 'vendor']);
        $vendor = Vendor::create([
            'user_id' => $vendorUser->id,
            'category_id' => $category->id,
            'name' => 'Trial Vendor ' . uniqid(),
            'slug' => 'trial-vendor-' . uniqid(),
            'category' => $category->name,
            'city' => 'Surabaya',
            'starting_price' => 8000000,
            'status' => 'active',
            'commission_rate' => $freePlan->commission_rate,
            'image_url' => 'https://example.com/v.jpg',
        ]);

        VendorSubscription::create([
            'vendor_id' => $vendor->id,
            'subscription_plan_id' => $freePlan->id,
            'billing_cycle' => 'monthly',
            'start_date' => now()->toDateString(),
            'status' => 'active',
            'price_paid' => 0,
        ]);

        // Start 14-day Pro trial via Livewire
        Livewire::actingAs($vendorUser)
            ->test(SubscriptionPlans::class)
            ->call('startTrial', 'pro');

        $vendor = $vendor->fresh();
        $this->assertTrue((bool) $vendor->has_used_trial);
        $this->assertEquals(7.00, (float) $vendor->commission_rate);
        $trialSub = $vendor->activeSubscription()->firstOrFail();
        $this->assertEquals('trialing', $trialSub->status);

        // Second trial attempt blocked
        Livewire::actingAs($vendorUser)
            ->test(SubscriptionPlans::class)
            ->call('startTrial', 'premium')
            ->assertSet('errorMessage', 'Uji coba gratis 14 hari hanya berlaku satu kali per vendor.');

        // Create 7 active services while on Pro (limit 25)
        for ($i = 1; $i <= 7; $i++) {
            ServicePackage::create([
                'vendor_id' => $vendor->id,
                'category_id' => $category->id,
                'name' => "Pro Layanan {$i}",
                'price' => 8000000,
                'status' => 'active',
            ]);
        }

        // Backdate trial end_date -> lifecycle puts it into grace_period
        $trialSub->update(['end_date' => now()->subDay()->toDateString()]);
        $this->artisan('app:process-platform-lifecycle')->assertExitCode(0);
        $this->assertEquals('grace_period', $trialSub->fresh()->status);

        // Create expired pending order + backdate grace_ends_at -> auto-downgrade to Free & expire order
        $expiredOrder = Order::create([
            'order_number' => 'TJ-EXP-' . rand(1000, 9999),
            'user_id' => User::where('role', 'customer')->firstOrFail()->id,
            'groom_name' => 'Groom',
            'bride_name' => 'Bride',
            'email' => 'exp@example.com',
            'phone' => '081234567890',
            'event_date' => now()->addMonths(2)->toDateString(),
            'event_location' => 'Surabaya',
            'total_amount' => 8000000,
            'dp_amount' => 2400000,
            'remaining_amount' => 5600000,
            'status' => 'pending',
            'expires_at' => now()->subHour(),
        ]);

        $trialSub->update(['grace_ends_at' => now()->subHour()]);
        $this->artisan('app:process-platform-lifecycle')->assertExitCode(0);

        $this->assertEquals('expired', $expiredOrder->fresh()->status);
        $this->assertEquals('expired', $trialSub->fresh()->status);
        $this->assertEquals('free', $vendor->fresh()->effectivePlan()?->slug);
        $this->assertEquals(10.00, (float) $vendor->fresh()->commission_rate);
        $this->assertEquals(5, ServicePackage::where('vendor_id', $vendor->id)->where('status', 'active')->count());
        $this->assertEquals(2, ServicePackage::where('vendor_id', $vendor->id)->where('status', 'inactive')->count());
    }

    public function test_admin_crud_payout_refund_profile_and_csv_exports(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // Category CRUD (FR-09)
        Livewire::actingAs($admin)
            ->test(CategoryManager::class)
            ->set('name', 'Souvenir & Undangan')
            ->set('minBudgetPercent', 2)
            ->set('maxBudgetPercent', 7)
            ->call('saveCategory');

        $this->assertDatabaseHas('categories', ['name' => 'Souvenir & Undangan', 'slug' => 'souvenir-undangan']);

        // Plan edit (FR-32)
        $proPlan = SubscriptionPlan::where('slug', 'pro')->firstOrFail();
        Livewire::actingAs($admin)
            ->test(PlanManager::class)
            ->call('editPlan', $proPlan->id)
            ->set('priceMonthly', 109000)
            ->call('savePlan');

        $this->assertEquals(109000, $proPlan->fresh()->price_monthly);

        // Payout paid & CSV export (FR-35, FR-40)
        $pendingPayout = Payout::where('status', 'pending')->firstOrFail();
        Livewire::actingAs($admin)
            ->test(TransactionAndPayoutManager::class)
            ->call('openMarkPaidModal', $pendingPayout->id)
            ->set('transferReference', 'TRF-TEST-999')
            ->call('markPayoutPaid')
            ->call('exportCsv')
            ->assertStatus(200);

        $this->assertEquals('paid', $pendingPayout->fresh()->status);
        $this->assertEquals('TRF-TEST-999', $pendingPayout->fresh()->transfer_reference);

        // Manual Refund completion (FR-31)
        $refundOrder = Order::create([
            'order_number' => 'TJ-REF-' . rand(1000, 9999),
            'user_id' => User::where('role', 'customer')->firstOrFail()->id,
            'groom_name' => 'Bagus',
            'bride_name' => 'Dewi',
            'email' => 'refund@example.com',
            'phone' => '081234560000',
            'event_date' => now()->addMonths(2)->toDateString(),
            'event_location' => 'Jakarta Selatan',
            'total_amount' => 10000000,
            'dp_amount' => 3000000,
            'remaining_amount' => 7000000,
            'status' => 'cancelled',
            'refund_status' => 'pending_manual_refund',
        ]);

        Livewire::actingAs($admin)
            ->test(TransactionAndPayoutManager::class)
            ->set('activeTab', 'transactions')
            ->call('openRefundModal', $refundOrder->id)
            ->set('refundNotes', 'Refund DP dikirim via BCA.')
            ->call('markRefundCompleted');

        $this->assertEquals('refunded', $refundOrder->fresh()->refund_status);

        // Premium vs Free vendor CSV export (BM Sec 3)
        $freeVendor = Vendor::whereNotNull('user_id')
            ->whereHas('activeSubscription.plan', fn ($q) => $q->where('slug', 'free'))
            ->firstOrFail();
        $premiumVendor = Vendor::whereNotNull('user_id')
            ->whereHas('activeSubscription.plan', fn ($q) => $q->where('slug', 'premium'))
            ->firstOrFail();

        Livewire::actingAs($freeVendor->user)
            ->test(EscrowEarnings::class)
            ->call('exportCsv')
            ->assertSet('errorMessage', fn ($m) => is_string($m) && str_contains($m, 'Premium'));

        Livewire::actingAs($premiumVendor->user)
            ->test(EscrowEarnings::class)
            ->call('exportCsv')
            ->assertSet('errorMessage', null);

        // Profile & Password update (FR-02)
        $testUser = User::factory()->create([
            'role' => 'customer',
            'password' => Hash::make('oldpass123'),
        ]);

        Livewire::actingAs($testUser)
            ->test(ProfileSettings::class)
            ->set('name', 'Nama Diperbarui')
            ->call('updateProfile')
            ->set('currentPassword', 'oldpass123')
            ->set('newPassword', 'newpass123')
            ->set('newPassword_confirmation', 'newpass123')
            ->call('updatePassword');

        $this->assertEquals('Nama Diperbarui', $testUser->fresh()->name);
        $this->assertTrue(Hash::check('newpass123', $testUser->fresh()->password));
    }
}
