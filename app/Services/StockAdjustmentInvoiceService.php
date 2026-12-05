<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\StockAdjustment;
use App\Services\Pdf\PdfTheme;
use Barryvdh\DomPDF\Facade\Pdf;
use RuntimeException;

class StockAdjustmentInvoiceService
{
    public function __construct(private PdfTheme $pdfTheme) {}

    public function generate(StockAdjustment $stockAdjustment): mixed
    {
        if ($stockAdjustment->status !== 'approved') {
            throw new RuntimeException(
                'A stock adjustment PDF can only be generated after it has been posted.'
            );
        }

        $stockAdjustment->load([
            'stockEntry',
            'items.variant.historicalProduct',
            'creator',
            'updater',
            'approver',
        ]);

        $setting = Setting::query()->latest('id')->first();

        return Pdf::loadView('invoices.stock-adjustment', [
            'stockAdjustment' => $stockAdjustment,
            'company' => [
                'name' => $setting?->company_name ?: 'Your Company',
                'address' => data_get($setting?->addresses, '0.address') ?: 'Your Company Address',
                'phone' => data_get($setting?->phones, '0.phone') ?: '+880 1XXX-XXXXXX',
                'email' => data_get($setting?->emails, '0.email') ?: 'info@example.com',
            ],
            'pdfCss' => $this->pdfTheme->css(),
        ])->setPaper('a4');
    }

    public function stream(StockAdjustment $stockAdjustment): mixed
    {
        return $this->generate($stockAdjustment)->stream(
            sprintf('stock-adjustment-%s.pdf', $stockAdjustment->reference_no)
        );
    }
}
