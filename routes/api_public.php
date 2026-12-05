<?php

use App\Http\Controllers\Api\V1\AdvertisementPopupController;
use App\Http\Controllers\Api\V1\FooterController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ParcelController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ProductReviewController;
use App\Http\Controllers\Api\V1\PushSubscriptionController;
use App\Http\Controllers\Api\V1\SettingController;
use Illuminate\Support\Facades\Route;

Route::controller(HomeController::class)->group(function () {
    Route::get('/home', 'index');
    Route::get('/home/navbar', 'navbar');
});

Route::controller(ProductController::class)->group(function () {
    Route::post('/products/filter', 'index')->name('products.filter');

    Route::post('/products/search', 'search')->name('products.search');

    Route::get('/products/{slug}', 'show')->name('products.show');
});

Route::controller(ProductReviewController::class)->group(function () {
    Route::get('/products/{slug}/reviews', 'index')->name('products.reviews.index');
});

Route::controller(FooterController::class)->group(function () {
    Route::get('/footer', 'index');
    Route::get('/footer/{slug}', 'show');
});

Route::get('/settings', [SettingController::class, 'index']);
Route::get('/notifications/store-activity', [NotificationController::class, 'storeActivity']);
Route::get('/notifications/firebase-config', [PushSubscriptionController::class, 'firebaseConfig']);

Route::get('/advertisement-popup', [AdvertisementPopupController::class, 'index'])
    ->name('advertisement-popup.index');

Route::get('/checkout/payment-methods', [OrderController::class, 'paymentMethods'])
    ->name('checkout.payment-methods');

Route::post('/orders/track', [ParcelController::class, 'trackGuest'])
    ->middleware('throttle:20,1')
    ->name('orders.track');

Route::post('/checkout/guest', [OrderController::class, 'storeGuest'])
    ->middleware('throttle:5,1')
    ->name('checkout.guest');
