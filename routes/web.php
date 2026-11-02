<?php

use App\Livewire\Home;
use App\Livewire\AiPlanner;
use App\Livewire\VendorCatalog;
use App\Livewire\VendorDetail;
use App\Livewire\Checkout;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/ai-planner', AiPlanner::class)->name('ai-planner');
Route::get('/vendor', VendorCatalog::class)->name('vendor.catalog');
Route::get('/vendor/{slug}', VendorDetail::class)->name('vendor.detail');
Route::get('/checkout', Checkout::class)->name('checkout');
