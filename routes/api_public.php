<?php

use App\Http\Controllers\Api\V1\AdvertisementPopupController;
use App\Http\Controllers\Api\V1\FooterController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ProductReviewController;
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

Route::get('/advertisement-popup', [AdvertisementPopupController::class, 'index'])
    ->name('advertisement-popup.index');
