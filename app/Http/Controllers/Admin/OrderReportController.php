<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Order\OrderReportService;
use App\Services\Pdf\PdfTheme;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderReportController extends Controller
{
    public function pdf(
        Request $request,
        OrderReportService $reports,
        PdfTheme $pdfTheme,
    ) {
        abort_unless(
            $request->user()?->hasRole(config('rbac.super_admin_role'))
                || $request->user()?->can('admin.access'),
            403,
        );

        $days = min(365, max(1, (int) $request->integer('days', 30)));

        return Pdf::loadView('reports.orders', [
            'report' => $reports->summary($days),
            'days' => $days,
            'pdfCss' => $pdfTheme->css(),
        ])->setPaper('a4')->download("order-report-{$days}-days.pdf");
    }
}
