<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\V1\CouponController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\ProductReviewController;
use App\Http\Controllers\Api\V1\PushSubscriptionController;
use App\Http\Controllers\Api\V1\WishlistController;
use Illuminate\Support\Facades\Route;

// Wishlist Routes
Route::controller(WishlistController::class)->group(function () {
    Route::get('/wishlist', 'index')->name('wishlist.index');
    Route::get('/wishlist/count', 'count')->name('wishlist.count');
    Route::delete('/wishlist', 'clear')->name('wishlist.clear');

    Route::get('/products/{slug}/wishlist', 'show')->name('products.wishlist.show');
    Route::post('/products/{slug}/wishlist', 'store')->name('products.wishlist.store');
    Route::delete('/products/{slug}/wishlist', 'destroy')->name('products.wishlist.destroy');
});

// Cart Routes
Route::prefix('cart')
    ->controller(CartController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/items', 'store');
        Route::patch('/items/{item}', 'update');
        Route::delete('/items/{item}', 'destroy');
        Route::delete('/', 'clear');
    });

Route::post('/coupons/validate', [CouponController::class, 'validateCoupon'])
    ->middleware('throttle:coupon-validation')
    ->name('coupons.validate');

Route::prefix('notifications')->controller(NotificationController::class)->group(function () {
    Route::get('/', 'index')->name('notifications.index');
    Route::get('/unread-count', 'unreadCount')->name('notifications.unread-count');
    Route::post('/{notification}/read', 'read')->name('notifications.read');
    Route::post('/read-all', 'readAll')->name('notifications.read-all');
});

Route::prefix('push-subscriptions')->controller(PushSubscriptionController::class)->group(function () {
    Route::post('/', 'store')->name('push-subscriptions.store');
    Route::delete('/{subscription}', 'destroy')->name('push-subscriptions.destroy');
});

// Protected Product Review Store (Throttled)
Route::controller(ProductReviewController::class)->group(function () {
    Route::post('/products/{slug}/reviews', 'store')
        ->middleware('throttle:10,1')
        ->name('products.reviews.store');
});
