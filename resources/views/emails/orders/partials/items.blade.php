<table class="items">
    <thead>
        <tr><th>Item</th><th class="right">Qty</th><th class="right">Total</th></tr>
    </thead>
    <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product_name ?: 'Product' }}<br><span class="muted">{{ $item->variant_name ?: $item->sku }}</span></td>
                <td class="right">{{ number_format((float) $item->quantity, 2) }}</td>
                <td class="right">{{ $order->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
