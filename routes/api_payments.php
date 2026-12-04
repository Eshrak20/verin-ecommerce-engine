<?php

use App\Http\Controllers\Api\Payment\SslcommerzPaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('payments/sslcommerz')
    ->name('payments.sslcommerz.')
    ->controller(SslcommerzPaymentController::class)
    ->group(function () {
        Route::post('/initiate', 'initiate')
            ->name('initiate');
    });