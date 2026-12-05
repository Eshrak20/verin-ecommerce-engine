<?php

use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ParcelController;
use Illuminate\Support\Facades\Route;

Route::prefix('orders')
    ->name('orders.')
    ->controller(OrderController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{order}', 'show')->name('show');

        Route::post('/{order}/cancel', 'cancel')
            ->name('cancel');
    });

Route::get('/parcels', [ParcelController::class, 'index'])->name('parcels.index');
Route::get('/orders/{order}/tracking', [ParcelController::class, 'show'])
    ->whereNumber('order')
    ->middleware('throttle:20,1')
    ->name('orders.tracking');
