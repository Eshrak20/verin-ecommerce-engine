<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stock Adjustment - {{ $stockAdjustment->reference_no }}</title>
    <style>
        {!! $pdfCss !!}

        @page { margin: 28px 32px; }
        body { color: #1e293b; font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        .header { border-bottom: 3px solid #111827; padding-bottom: 14px; }
        .company { color: #111827; font-size: 20px; font-weight: bold; }
        .muted { color: #64748b; }
        .right { text-align: right; }
        .title { color: #111827; font-size: 18px; font-weight: bold; margin: 20px 0 4px; }
        .meta, .items { border-collapse: collapse; width: 100%; }
        .meta td { padding: 4px 0; width: 50%; }
        .label { color: #64748b; font-size: 9px; text-transform: uppercase; }
        .items { margin-top: 22px; }
        .items th { background: #111827; color: white; padding: 9px 7px; text-align: left; }
        .items td { border-bottom: 1px solid #d1d5db; padding: 9px 7px; }
        .items tr:nth-child(even) td { background: #f3f4f6; }
        .number { text-align: right; }
        .status { background: #e5e7eb; color: #111827; font-weight: bold; padding: 5px 9px; }
        .notes { background: #f3f4f6; margin-top: 20px; padding: 10px; }
        .footer { border-top: 1px solid #cbd5e1; color: #64748b; margin-top: 28px; padding-top: 8px; text-align: center; }
    </style>
</head>
<body>
    <table class="header"><tr>
        <td><div class="company">{{ $company['name'] }}</div><div class="muted">{{ $company['address'] }}</div><div class="muted">{{ $company['phone'] }} · {{ $company['email'] }}</div></td>
        <td class="right"><div class="title">STOCK ADJUSTMENT</div><span class="status">POSTED</span></td>
    </tr></table>

    <table class="meta">
        <tr><td><div class="label">Reference No.</div>{{ $stockAdjustment->reference_no }}</td><td class="right"><div class="label">Stock Entry</div>{{ $stockAdjustment->stockEntry?->reference_no ?? 'N/A' }}</td></tr>
        <tr><td><div class="label">Reason</div>{{ $stockAdjustment->reason?->label() ?? ucfirst((string) $stockAdjustment->reason) }}</td><td class="right"><div class="label">Posted At</div>{{ $stockAdjustment->approved_at?->format('d M Y, h:i A') ?? 'N/A' }}</td></tr>
    </table>

    <table class="items">
        <thead><tr><th>#</th><th>Product / Variant</th><th>SKU</th><th class="number">System Qty</th><th class="number">New Qty</th><th class="number">Difference</th></tr></thead>
        <tbody>
            @foreach ($stockAdjustment->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->variant?->historicalProduct?->name ?? 'N/A' }}<br><span class="muted">{{ $item->variant?->name ?? '' }}</span></td>
                    <td>{{ $item->variant?->sku ?? 'N/A' }}</td>
                    <td class="number">{{ number_format((float) $item->system_quantity, 3) }}</td>
                    <td class="number">{{ number_format((float) $item->actual_quantity, 3) }}</td>
                    <td class="number">{{ number_format((float) $item->difference, 3) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (filled($stockAdjustment->notes))<div class="notes"><div class="label">Notes</div>{{ $stockAdjustment->notes }}</div>@endif
    <div class="footer">Prepared by {{ $stockAdjustment->creator?->name ?? 'System' }} · This document records a posted stock adjustment.</div>
</body>
</html>
