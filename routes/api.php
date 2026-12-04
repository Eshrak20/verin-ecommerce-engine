<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public SSLCOMMERZ Callbacks
|--------------------------------------------------------------------------
| These routes must remain accessible to the payment gateway.
*/
require __DIR__ . '/api_sslcommerz.php';

/*
|--------------------------------------------------------------------------
| API v1
|--------------------------------------------------------------------------
*/
Route::prefix('v1')
    ->middleware('api.token')
    ->group(function () {

        // Authentication
        Route::prefix('auth')->group(function () {
            require __DIR__ . '/api_auth.php';
        });

        // Public catalog, banners, categories, products, etc.
        require __DIR__ . '/api_public.php';

        // Authenticated endpoints
        Route::middleware('auth:sanctum')->group(function () {
            require __DIR__ . '/api_protected.php';

            // Orders and checkout
            require __DIR__ . '/api_orders.php';

            // Payment session initiation
            require __DIR__ . '/api_payments.php';
        });
    });