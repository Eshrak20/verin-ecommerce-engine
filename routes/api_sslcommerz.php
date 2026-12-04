<?php

use App\Http\Controllers\Api\Payment\SslcommerzCallbackController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/payments/sslcommerz')
    ->name('payments.sslcommerz.')
    ->controller(SslcommerzCallbackController::class)
    ->group(function () {
        Route::match(['get', 'post'], '/success', 'success')
            ->name('success');

        Route::match(['get', 'post'], '/fail', 'fail')
            ->name('fail');

        Route::match(['get', 'post'], '/cancel', 'cancel')
            ->name('cancel');

        Route::post('/ipn', 'ipn')
            ->name('ipn');
    });