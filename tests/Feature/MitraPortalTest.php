<?php

namespace Tests\Feature;

use App\Livewire\Mitra\Dashboard;
use App\Livewire\Mitra\EscrowEarnings;
use App\Livewire\Mitra\IncomingOrders;
use App\Livewire\Mitra\ScheduleCalendar;
use App\Livewire\Mitra\ServicesManager;
use App\Livewire\Mitra\SubscriptionPlans;
use App\Models\Order;
use App\Models\ServicePackage;
use App\Models\Vendor;
use Livewire\Livewire;
use Tests\TestCase;

class MitraPortalTest extends TestCase
{
    public function test_can_access_mitra_dashboard(): void
    {
        $response = $this->get('/mitra');
        $response->assertStatus(200);
        $response->assertSee('Portal Mitra Atelier');
    }

    public function test_can_access_mitra_services_manager(): void
    {
        $response = $this->get('/mitra/layanan');
        $response->assertStatus(200);
        $response->assertSee('Tabel Paket Layanan Atelier');
        $response->assertSee('Add-on & Extra Services');
    }

    public function test_can_access_mitra_incoming_orders(): void
    {
        $response = $this->get('/mitra/pesanan');
        $response->assertStatus(200);
        $response->assertSee('Kelola Reservasi Pengantin Tanpa Meleset');
    }

    public function test_can_access_mitra_schedule_calendar(): void
    {
        $response = $this->get('/mitra/jadwal');
        $response->assertStatus(200);
        $response->assertSee('Cegah Double-Booking dengan Pengaturan Kalender Pintar');
    }

    public function test_can_access_mitra_escrow_earnings(): void
    {
        $response = $this->get('/mitra/pendapatan');
        $response->assertStatus(200);
        $response->assertSee('Sistem Pembayaran Terproteksi, Bebas Drama Pelunasan Klien');
    }

    public function test_can_access_mitra_subscription_plans(): void
    {
        $response = $this->get('/mitra/langganan');
        $response->assertStatus(200);
        $response->assertSee('Pilihan Paket Kemitraan yang Menyesuaikan Skala Usaha Anda');
    }

    public function test_livewire_services_manager_component(): void
    {
        Livewire::test(ServicesManager::class)
            ->set('packagePrice', 55000000)
            ->set('dpRate', 40)
            ->call('saveChanges')
            ->assertSet('packagePrice', 55000000)
            ->assertDispatched('toast');
    }

    public function test_livewire_incoming_orders_filter(): void
    {
        Livewire::test(IncomingOrders::class)
            ->call('setFilter', 'menunggu')
            ->assertSet('activeFilter', 'menunggu')
            ->call('setFilter', 'all')
            ->assertSet('activeFilter', 'all');
    }

    public function test_livewire_subscription_plan_toggle(): void
    {
        Livewire::test(SubscriptionPlans::class)
            ->call('toggleBilling', 'yearly')
            ->assertSet('billingCycle', 'yearly')
            ->call('toggleFaq', 1)
            ->assertSet('activeFaq', 1);
    }
}

