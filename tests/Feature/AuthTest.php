<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang Kembali');
        $response->assertSee('Akses Cepat Mode Uji Coba');
    }

    public function test_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Buat Akun Baru');
        $response->assertSee('Calon Pengantin');
        $response->assertSee('Mitra / Vendor');
    }

    public function test_users_can_authenticate_using_the_login_component(): void
    {
        $email = 'pengantin.' . uniqid() . '@example.com';
        $user = User::factory()->create([
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        Livewire::test(Login::class)
            ->set('email', $email)
            ->set('password', 'password123')
            ->call('authenticate')
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_vendor_user_redirects_to_mitra_dashboard_on_login(): void
    {
        $email = 'vendor.' . uniqid() . '@example.com';
        $vendorUser = User::factory()->create([
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'vendor',
        ]);

        Livewire::test(Login::class)
            ->set('email', $email)
            ->set('password', 'password123')
            ->call('authenticate')
            ->assertRedirect(route('mitra.dashboard'));

        $this->assertAuthenticatedAs($vendorUser);
    }

    public function test_admin_user_redirects_to_admin_dashboard_on_login(): void
    {
        $email = 'admin.' . uniqid() . '@example.com';
        $adminUser = User::factory()->create([
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        Livewire::test(Login::class)
            ->set('email', $email)
            ->set('password', 'password123')
            ->call('authenticate')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($adminUser);
    }

    public function test_forgot_password_screen_can_be_rendered(): void
    {
        $this->get('/lupa-sandi')->assertStatus(200);
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $email = 'user.' . uniqid() . '@example.com';
        $user = User::factory()->create([
            'email' => $email,
            'password' => Hash::make('secretpass'),
        ]);

        Livewire::test(Login::class)
            ->set('email', $email)
            ->set('password', 'wrongpassword')
            ->call('authenticate')
            ->assertSet('errorMessage', 'Email atau kata sandi yang Anda masukkan tidak sesuai.');

        $this->assertGuest();
    }

    public function test_quick_demo_login_works(): void
    {
        Livewire::test(Login::class)
            ->call('quickLogin', 'customer')
            ->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_new_customer_can_register(): void
    {
        $email = 'customer.' . uniqid() . '@example.com';

        Livewire::test(Register::class)
            ->set('name', 'Bima & Sinta')
            ->set('email', $email)
            ->set('phone', '081234567899')
            ->set('role', 'customer')
            ->set('password', 'rahasia123')
            ->set('password_confirmation', 'rahasia123')
            ->set('terms', true)
            ->call('register')
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'customer',
        ]);

        $this->assertAuthenticated();
    }

    public function test_new_vendor_can_register(): void
    {
        $email = 'vendor.' . uniqid() . '@example.com';
        $category = Category::first();

        Livewire::test(Register::class)
            ->set('name', 'Maya Dewi')
            ->set('email', $email)
            ->set('phone', '081298765432')
            ->set('role', 'vendor')
            ->set('vendorName', 'Maya Atelier Studio')
            ->set('categoryId', $category?->id)
            ->set('city', 'Bandung')
            ->set('description', 'Studio fotografi dan dekorasi pernikahan intimate sejak 2018.')
            ->set('documentNotes', 'NIB 9120001122334 / Instagram @maya.atelier')
            ->set('password', 'rahasia123')
            ->set('password_confirmation', 'rahasia123')
            ->set('terms', true)
            ->call('register')
            ->assertRedirect(route('mitra.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'vendor',
        ]);

        $this->assertDatabaseHas('vendors', [
            'name' => 'Maya Atelier Studio',
            'city' => 'Bandung',
            'status' => 'pending',
        ]);

        $this->assertAuthenticated();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/logout');
        $response->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
