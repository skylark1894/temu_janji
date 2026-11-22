<?php

use App\Livewire\Home;
use App\Livewire\AiPlanner;
use App\Livewire\VendorCatalog;
use App\Livewire\VendorDetail;
use App\Livewire\Checkout;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\ProfileSettings;
use App\Livewire\Customer\MyOrders as CustomerMyOrders;
use App\Livewire\Mitra\Dashboard as MitraDashboard;
use App\Livewire\Mitra\ServicesManager as MitraServicesManager;
use App\Livewire\Mitra\IncomingOrders as MitraIncomingOrders;
use App\Livewire\Mitra\ScheduleCalendar as MitraScheduleCalendar;
use App\Livewire\Mitra\EscrowEarnings as MitraEscrowEarnings;
use App\Livewire\Mitra\SubscriptionPlans as MitraSubscriptionPlans;
use App\Livewire\Mitra\ProfileManager as MitraProfileManager;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\VendorVerification as AdminVendorVerification;
use App\Livewire\Admin\CategoryManager as AdminCategoryManager;
use App\Livewire\Admin\PlanManager as AdminPlanManager;
use App\Livewire\Admin\TransactionAndPayoutManager as AdminTransactionAndPayoutManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Auth Routes (Login, Register, Password Reset, Logout)
Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');
Route::get('/lupa-sandi', ForgotPassword::class)->name('password.request');
Route::get('/reset-sandi/{token}', ResetPassword::class)->name('password.reset');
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

Route::middleware('auth')->group(function () {
    Route::get('/profil', ProfileSettings::class)->name('profile.settings');
    Route::get('/pesanan-saya', CustomerMyOrders::class)->name('customer.orders');
});

// Mitra & Vendor Portal Routes - Restricted to vendor & admin roles
Route::prefix('mitra')->name('mitra.')->middleware(['role:vendor,admin'])->group(function () {
    Route::get('/', MitraDashboard::class)->name('dashboard');
    Route::get('/layanan', MitraServicesManager::class)->name('layanan');
    Route::get('/pesanan', MitraIncomingOrders::class)->name('pesanan');
    Route::get('/jadwal', MitraScheduleCalendar::class)->name('jadwal');
    Route::get('/pendapatan', MitraEscrowEarnings::class)->name('pendapatan');
    Route::get('/langganan', MitraSubscriptionPlans::class)->name('langganan');
    Route::get('/profil', MitraProfileManager::class)->name('profil');
});

// Admin Portal Routes - Restricted to admin role
Route::prefix('admin')->name('admin.')->middleware(['role:admin'])->group(function () {
    Route::get('/', AdminDashboard::class)->name('dashboard');
    Route::get('/vendor', AdminVendorVerification::class)->name('vendors');
    Route::get('/kategori', AdminCategoryManager::class)->name('categories');
    Route::get('/paket-langganan', AdminPlanManager::class)->name('plans');
    Route::get('/transaksi', AdminTransactionAndPayoutManager::class)->name('transactions');
});
