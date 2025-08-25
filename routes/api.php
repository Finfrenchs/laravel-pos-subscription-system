<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\DeviceController;
use App\Http\Controllers\Api\V1\LicenseController;
use App\Http\Controllers\Api\V1\PaymentConfirmationController;
use App\Http\Controllers\Api\V1\PlanController;
use App\Http\Controllers\Api\V1\SubscriptionController;
use App\Http\Controllers\Api\V1\TrialController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/auth/register-merchant', [AuthController::class, 'registerMerchant']);
    Route::get('/plans', [PlanController::class, 'index']);

    // Protected routes (require Sanctum authentication)
    Route::middleware('auth:sanctum')->group(function () {
        // Device management
        Route::post('/devices/register', [DeviceController::class, 'register']);

        // Subscription management
        Route::get('/subscription/status', [SubscriptionController::class, 'status']);

        // Checkout and payments (with throttling)
        Route::middleware('throttle:5,1')->group(function () {
            Route::post('/checkout', [CheckoutController::class, 'checkout']);
            Route::get('/checkout/status', [CheckoutController::class, 'status']);
            Route::post('/checkout/cancel', [CheckoutController::class, 'cancel']);
        });

        // Payment confirmations
        Route::post('/payment-confirmations', [PaymentConfirmationController::class, 'store']);
        Route::get('/payment-confirmations', [PaymentConfirmationController::class, 'index']);

        // License management
        Route::post('/license/issue', [LicenseController::class, 'issue']);
        Route::post('/license/refresh', [LicenseController::class, 'refresh']);
        Route::post('/license/validate', [LicenseController::class, 'validate']);

        // Trial management (with throttling)
        Route::middleware('throttle:2,60')->group(function () {
            Route::post('/trial/start', [TrialController::class, 'start']);
            Route::get('/trial/status', [TrialController::class, 'status']);
            Route::post('/trial/convert', [TrialController::class, 'convert']);
        });
    });
});
