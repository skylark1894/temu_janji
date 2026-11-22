<?php

use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\RecommendationController;
use App\Http\Controllers\Api\VendorApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // 1. AI Recommendation & Optimizer Endpoints (FR-13 - FR-20, UC-07, UC-08)
    Route::post('/recommendations/extract', [RecommendationController::class, 'extractPreferences']);
    Route::post('/recommendations/generate', [RecommendationController::class, 'generate']);
    Route::post('/recommendations/chat', [RecommendationController::class, 'chat']);

    // 2. Midtrans Payments & Webhooks (FR-25 - FR-28, UC-11)
    Route::post('/payments/snap-token', [PaymentController::class, 'createSnapToken']);
    Route::post('/payments/midtrans-webhook', [PaymentController::class, 'handleWebhook']);

    // 3. Categories & Vendor Availabilities (FR-09, FR-11, UC-05, UC-06)
    Route::get('/categories', [VendorApiController::class, 'categories']);
    Route::get('/vendors/{vendor}/availabilities', [VendorApiController::class, 'availabilities']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
