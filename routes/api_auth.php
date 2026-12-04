<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CouponController;
use Illuminate\Support\Facades\Route;

// Public Auth Endpoints
Route::controller(AuthController::class)->group(function () {
    Route::post('/signup', 'signup');
    Route::post('/login', 'login')->middleware('throttle:auth-sensitive');
    Route::post('/forgot-password', 'forgotPassword')->middleware('throttle:auth-sensitive');
    Route::post('/reset-password', 'resetPassword');
    Route::post('/send-otp', 'sendOtp')->middleware('throttle:auth-sensitive');
    Route::post('/verify-otp', 'verifyOtp')->middleware('throttle:auth-sensitive');
    Route::post('/resend-otp', 'resendOtp')->middleware('throttle:auth-sensitive');
    Route::post('/verify-email', 'verifyEmail')->middleware('throttle:auth-sensitive');
});

// Authenticated Profile Endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/myprofile', 'myprofile');
        Route::post('/update-profile', 'updateProfile');
        Route::post('/logout', 'logout');
        Route::post('/change-password', 'changePassword');
    });
});

// Coupon Validation
Route::post('/coupons/validate', [CouponController::class, 'validateCoupon'])
    ->middleware('throttle:coupon-validation');