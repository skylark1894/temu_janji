<?php

namespace Tests\Feature;

use App\Livewire\Mitra\Dashboard;
use App\Livewire\Mitra\EscrowEarnings;
use App\Livewire\Mitra\IncomingOrders;
use App\Livewire\Mitra\ScheduleCalendar;
use App\Livewire\Mitra\ServicesManager;
use App\Livewire\Mitra\SubscriptionPlans;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class MitraPortalTest extends TestCase
{
    use DatabaseTransactions;

    protected User $vendorUser;
    protected User $customerUser;
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->vendorUser = User::where('role', 'vendor')->first() ?? User::factory()->create(['role' => 'vendor']);
        $this->customerUser = User::where('role', 'customer')->first() ?? User::factory()->create(['role' => 'customer']);
        $this->adminUser = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/mitra');
        $response->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_mitra_portal(): void
    {
        $response = $this->actingAs($this->customerUser)->get('/mitra');
        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');
    }

    public function test_vendor_can_access_mitra_dashboard(): void
    {
        $response = $this->actingAs($this->vendorUser)->get('/mitra');
        $response->assertStatus(200);
        $response->assertSee('Portal Mitra Atelier');
    }

    public function test_admin_can_access_mitra_portal(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/mitra');
        $response->assertStatus(200);
    }

    public function test_vendor_can_access_mitra_services_manager(): void
    {
        $response = $this->actingAs($this->vendorUser)->get('/mitra/layanan');
        $response->assertStatus(200);
        $response->assertSee('Tabel Paket Layanan Atelier');
        $response->assertSee('Add-on & Extra Services');
    }

    public function test_vendor_can_access_mitra_incoming_orders(): void
    {
        $response = $this->actingAs($this->vendorUser)->get('/mitra/pesanan');
        $response->assertStatus(200);
        $response->assertSee('Kelola Reservasi Pengantin Tanpa Meleset');
    }

    public function test_vendor_can_access_mitra_schedule_calendar(): void
    {
        $response = $this->actingAs($this->vendorUser)->get('/mitra/jadwal');
        $response->assertStatus(200);
        $response->assertSee('Cegah Double-Booking dengan Pengaturan Kalender Pintar');
    }

    public function test_vendor_can_access_mitra_escrow_earnings(): void
    {
        $response = $this->actingAs($this->vendorUser)->get('/mitra/pendapatan');
        $response->assertStatus(200);
        $response->assertSee('Sistem Pembayaran Terproteksi, Bebas Drama Pelunasan Klien');
    }

    public function test_vendor_can_access_mitra_subscription_plans(): void
    {
        $response = $this->actingAs($this->vendorUser)->get('/mitra/langganan');
        $response->assertStatus(200);
        $response->assertSee('Pilihan Paket Kemitraan yang Menyesuaikan Skala Usaha Anda');
    }

    public function test_vendor_can_access_mitra_profile_manager(): void
    {
        $response = $this->actingAs($this->vendorUser)->get('/mitra/profil');
        $response->assertStatus(200);
    }

    public function test_livewire_services_manager_component_as_vendor(): void
    {
        Livewire::actingAs($this->vendorUser)
            ->test(ServicesManager::class)
            ->set('packagePrice', 55000000)
            ->set('dpRate', 40)
            ->call('saveChanges')
            ->assertSet('packagePrice', 55000000)
            ->assertDispatched('toast');
    }

    public function test_livewire_incoming_orders_filter_as_vendor(): void
    {
        Livewire::actingAs($this->vendorUser)
            ->test(IncomingOrders::class)
            ->call('setFilter', 'pending')
            ->assertSet('activeFilter', 'pending')
            ->call('setFilter', 'all')
            ->assertSet('activeFilter', 'all');
    }

    public function test_livewire_subscription_plan_toggle_as_vendor(): void
    {
        Livewire::actingAs($this->vendorUser)
            ->test(SubscriptionPlans::class)
            ->call('toggleBilling', 'yearly')
            ->assertSet('billingCycle', 'yearly')
            ->call('toggleFaq', 1)
            ->assertSet('activeFaq', 1);
    }
}
