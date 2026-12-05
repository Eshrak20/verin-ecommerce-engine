{{-- Purchase Items --}}
<table class="items-table">
    <thead>
        <tr>
            <th class="col-index">#</th>
            <th class="col-variant">Variant</th>
            <th class="col-sku">SKU</th>
            <th class="col-qty text-center">Qty</th>
            <th class="col-cost text-right">Unit Cost</th>
            <th class="col-total text-right">Total</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($stockEntry->items as $index => $item)
            <tr>
                <td class="col-index item-row-index">
                    {{ $index + 1 }}
                </td>

                <td class="col-variant">
                    <div class="variant-name">
                        {{ $item->variant?->historicalProduct?->name ?? 'N/A' }}
                    </div>

                    @if ($item->variant?->name)
                        <div class="sku">
                            {{ $item->variant->name }}
                        </div>
                    @endif
                </td>

                <td class="col-sku item-sku">
                    {{ $item->variant?->sku ?? 'N/A' }}
                </td>

                <td class="col-qty text-center">
                    {{ number_format($item->quantity) }}
                </td>

                <td class="col-cost text-right">
                   {{ number_format((float) $item->unit_cost, 2) }}
                </td>

                <td class="col-total text-right">
                    <strong class="item-total-cost">
                        {{ number_format((float) $item->total_cost, 2) }}
                    </strong>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>