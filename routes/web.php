<?php

use App\Http\Controllers\Admin\OrderReportController;
use App\Http\Controllers\Api\V1\PushSubscriptionController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Models\StockAdjustment;
use App\Models\StockEntry;
use App\Services\StockAdjustmentInvoiceService;
use App\Services\StockEntryInvoiceService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/home', HomeController::class);

Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('auth.google.callback');

Route::middleware('auth')
    ->get('/admin/reports/orders.pdf', [OrderReportController::class, 'pdf'])
    ->name('admin.reports.orders.pdf');

Route::middleware('auth')
    ->post('/admin/push-subscriptions', [PushSubscriptionController::class, 'storeWeb'])
    ->name('admin.push-subscriptions.store');

Route::get(
    '/stock-entries/{stockEntry}/invoice',
    function (
        StockEntry $stockEntry,
        StockEntryInvoiceService $invoiceService
    ) {
        return $invoiceService->stream($stockEntry);
    }
)
    ->name('stock-entries.invoice');

Route::middleware('auth')
    ->get(
        '/stock-adjustments/{stockAdjustment}/pdf',
        function (
            StockAdjustment $stockAdjustment,
            StockAdjustmentInvoiceService $invoiceService
        ) {
            return $invoiceService->stream($stockAdjustment);
        }
    )
    ->name('stock-adjustments.pdf');
Route::post('/swagger/generate', function () {
    abort_unless(app()->environment('local'), 404);

    try {
        Artisan::call('l5-swagger:generate');

        return back()->with(
            'swagger_status',
            'Swagger documentation generated successfully.'
        );
    } catch (Throwable $exception) {
        report($exception);

        return back()->with(
            'swagger_error',
            'Swagger generation failed. Check your Laravel logs.'
        );
    }
})->name('swagger.generate');
