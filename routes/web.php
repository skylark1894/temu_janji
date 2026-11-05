<?php

use App\Livewire\Home;
use App\Livewire\AiPlanner;
use App\Livewire\VendorCatalog;
use App\Livewire\VendorDetail;
use App\Livewire\Checkout;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Mitra\Dashboard as MitraDashboard;
use App\Livewire\Mitra\ServicesManager as MitraServicesManager;
use App\Livewire\Mitra\IncomingOrders as MitraIncomingOrders;
use App\Livewire\Mitra\ScheduleCalendar as MitraScheduleCalendar;
use App\Livewire\Mitra\EscrowEarnings as MitraEscrowEarnings;
use App\Livewire\Mitra\SubscriptionPlans as MitraSubscriptionPlans;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Auth Routes (Login, Register, Logout)
Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');
Route::match(['get', 'post'], '/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

// Client & Couple Routes
Route::get('/', Home::class)->name('home');
Route::get('/ai-planner', AiPlanner::class)->name('ai-planner');
Route::get('/vendor', VendorCatalog::class)->name('vendor.catalog');
Route::get('/vendor/{slug}', VendorDetail::class)->name('vendor.detail');
Route::get('/checkout', Checkout::class)->name('checkout');

// Mitra & Vendor Portal Routes - Restricted to vendor & admin roles
Route::prefix('mitra')->name('mitra.')->middleware(['role:vendor,admin'])->group(function () {
    Route::get('/', MitraDashboard::class)->name('dashboard');
    Route::get('/layanan', MitraServicesManager::class)->name('layanan');
    Route::get('/pesanan', MitraIncomingOrders::class)->name('pesanan');
    Route::get('/jadwal', MitraScheduleCalendar::class)->name('jadwal');
    Route::get('/pendapatan', MitraEscrowEarnings::class)->name('pendapatan');
    Route::get('/langganan', MitraSubscriptionPlans::class)->name('langganan');
});
