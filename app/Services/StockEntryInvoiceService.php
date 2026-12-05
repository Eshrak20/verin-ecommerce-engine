<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\StockEntry;
use App\Services\Pdf\PdfTheme;
use Barryvdh\DomPDF\Facade\Pdf;
use RuntimeException;

class StockEntryInvoiceService
{
    public function __construct(private PdfTheme $pdfTheme) {}

    public function generate(StockEntry $stockEntry)
    {
        if ($stockEntry->status !== 'posted') {
            throw new RuntimeException(
                'Purchase invoice can only be generated for posted stock entries.'
            );
        }

        $stockEntry->load([
            'supplier',
            'items.variant.historicalProduct',
        ]);

        $setting = Setting::query()
            ->latest('id')
            ->first();

        $logoPath = data_get(
            $setting?->logos,
            'light_theme'
        );

        $company = [
            'name' => $setting?->company_name ?: 'Your Company',

            'address' => data_get(
                $setting?->addresses,
                '0.address'
            ) ?: 'Your Company Address',

            'phone' => data_get(
                $setting?->phones,
                '0.phone'
            ) ?: '+880 1XXX-XXXXXX',

            'email' => data_get(
                $setting?->emails,
                '0.email'
            ) ?: 'info@example.com',

            'logo' => $logoPath
                ? app(CloudinaryService::class)->url($logoPath)
                : null,
        ];

        $subtotal = $stockEntry->items->sum(
            fn ($item) => (float) $item->total_cost
        );

        $invoiceCss = $this->loadInvoiceCss();

        return Pdf::loadView('invoices.stock-entry', [
            'stockEntry' => $stockEntry,
            'company' => $company,
            'subtotal' => $subtotal,
            'invoiceCss' => $invoiceCss,
        ])
            ->setPaper('a4')
            ->setOption('isRemoteEnabled', true);
    }

    public function stream(StockEntry $stockEntry)
    {
        $pdf = $this->generate($stockEntry);

        $filename = sprintf(
            'purchase-invoice-%s.pdf',
            $stockEntry->reference_no
        );

        return $pdf->stream($filename);
    }

    public function download(StockEntry $stockEntry)
    {
        $pdf = $this->generate($stockEntry);

        $filename = sprintf(
            'purchase-invoice-%s.pdf',
            $stockEntry->reference_no
        );

        return $pdf->download($filename);
    }

    private function loadInvoiceCss(): string
    {
        $files = [
            'stock-entry.css',

            'partials/header/header.css',
            'partials/meta/meta.css',
            'partials/items/items.css',
            'partials/summary/summary.css',
            'partials/signature/signature.css',
            'partials/footer/footer.css',
        ];

        return collect($files)
            ->map(
                fn (string $file) => file_get_contents(
                    resource_path("views/invoices/{$file}")
                )
            )
            ->push($this->pdfTheme->css())
            ->implode("\n");
    }
}
