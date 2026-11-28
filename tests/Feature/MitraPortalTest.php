<?php

namespace Tests\Feature;

use App\Livewire\Mitra\Dashboard;
use App\Livewire\Mitra\EscrowEarnings;
use App\Livewire\Mitra\IncomingOrders;
use App\Livewire\Mitra\ProfileManager;
use App\Livewire\Mitra\ScheduleCalendar;
use App\Livewire\Mitra\ServicesManager;
use App\Livewire\Mitra\SubscriptionPlans;
use App\Livewire\VendorDetail;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_vendor_can_upload_banner_gallery_and_manage_full_catalog_content(): void
    {
        Storage::fake('public');

        $bannerFile = UploadedFile::fake()->image('banner-atelier.jpg', 1200, 800);
        $galleryFile1 = UploadedFile::fake()->image('galeri-1.jpg', 800, 600);
        $galleryFile2 = UploadedFile::fake()->image('galeri-2.jpg', 800, 600);
        $pkgPhoto = UploadedFile::fake()->image('paket-royal.jpg', 800, 600);

        // 1. Manage Banner, Gallery, Themes, Features, Badge & Price Range in ProfileManager
        Livewire::actingAs($this->vendorUser)
            ->test(ProfileManager::class)
            ->set('bannerUpload', $bannerFile)
            ->set('galleryUploads', [$galleryFile1, $galleryFile2])
            ->set('badge', 'Signature Fine Dining')
            ->set('priceRange', 'Rp 15.000.000 - Rp 50.000.000')
            ->set('themes', [
                ['name' => 'Royal Botanical Table', 'desc' => 'Dekorasi meja jamuan bunga segar'],
            ])
            ->set('features', [
                'Sesi Food Tasting 6 Pax',
                'Prasmanan VIP Keluarga',
            ])
            ->call('saveProfile')
            ->assertHasNoErrors();

        $vendor = $this->vendorUser->vendor->fresh();
        $this->assertStringStartsWith('/storage/vendors/banners/', $vendor->image_url);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $vendor->image_url));
        $this->assertGreaterThanOrEqual(3, count($vendor->gallery));
        $this->assertEquals('Signature Fine Dining', $vendor->badge);
        $this->assertEquals('Royal Botanical Table', $vendor->themes[0]['name']);
        $this->assertContains('Sesi Food Tasting 6 Pax', $vendor->features);

        // 2. Manage Package CRUD + Photo Upload + Tier + Features + Delete in ServicesManager
        Livewire::actingAs($this->vendorUser)
            ->test(ServicesManager::class)
            ->call('openAddModal')
            ->set('newName', 'Paket Platinum Bespoke 700 Pax')
            ->set('newTier', 'platinum')
            ->set('newPrice', 42000000)
            ->set('newPax', 700)
            ->set('newUnit', 'paket')
            ->set('newIsPopular', true)
            ->set('newDescription', 'Jamuan megah 700 tamu dengan live station premium.')
            ->set('newFeaturesText', "Buffet 700 Porsi\n5 Live Stalls")
            ->set('newPackagePhotos', [$pkgPhoto])
            ->call('createPackage')
            ->assertHasNoErrors();

        $createdPkg = ServicePackage::where('vendor_id', $vendor->id)
            ->where('name', 'Paket Platinum Bespoke 700 Pax')
            ->firstOrFail();

        $this->assertEquals('platinum', $createdPkg->tier);
        $this->assertEquals(700, $createdPkg->pax);
        $this->assertTrue($createdPkg->is_popular);
        $this->assertContains('Buffet 700 Porsi', $createdPkg->features);
        $this->assertStringStartsWith('/storage/packages/', $createdPkg->images[0]);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $createdPkg->images[0]));

        // Public detail page reflects updated vendor & package content + interactive package detail modal
        $this->get('/vendor/' . $vendor->slug)
            ->assertStatus(200)
            ->assertSee('Signature Fine Dining')
            ->assertSee('Royal Botanical Table')
            ->assertSee('Paket Platinum Bespoke 700 Pax');

        Livewire::test(VendorDetail::class, ['slug' => $vendor->slug])
            ->call('openPackageDetail', $createdPkg->id)
            ->assertSet('detailPackageId', $createdPkg->id)
            ->assertSee('Jamuan megah 700 tamu dengan live station premium.');

        // Delete newly created package (has no orders) and verify Mitra detail modal
        Livewire::actingAs($this->vendorUser)
            ->test(ServicesManager::class)
            ->call('openDetailModal', $createdPkg->id)
            ->assertSet('detailModalOpen', true)
            ->call('deletePackage', $createdPkg->id);

        $this->assertDatabaseMissing('service_packages', ['id' => $createdPkg->id]);
    }
}
