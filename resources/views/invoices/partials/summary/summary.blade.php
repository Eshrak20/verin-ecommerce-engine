{{-- Notes & Invoice Summary Side-by-Side Wrapper --}}
@php
    use App\Helpers\NumberHelper;
@endphp

<table class="bottom-layout-table">
    <tr>
        {{-- Left Side: Notes Block --}}
        <td class="bottom-left-col">
            @if (!empty($stockEntry->notes))
                <div class="notes">
                    <div class="notes-title">Notes</div>
                    <div class="notes-content">
                        {{ $stockEntry->notes }}
                    </div>
                </div>
            @endif
        </td>

        {{-- Right Side: Invoice Summary Block --}}
        <td class="bottom-right-col">
            <div class="summary-wrapper">
                <table class="summary-table">
                    <tr>
                        <td class="summary-label">Total Items</td>
                        <td class="summary-value">
                            {{ $stockEntry->items->count() }}
                        </td>
                    </tr>

                    <tr>
                        <td class="summary-label">Total Quantity</td>
                        <td class="summary-value">
                            {{ number_format($stockEntry->items->sum('quantity')) }}
                        </td>
                    </tr>
                    <tr class="grand-total-row">
                        <td class="summary-label-total">Grand Total</td>
                        <td class="summary-value-total text-right">
                            tk {{ number_format($subtotal, 2) }}
                        </td>
                    </tr>
                    <tr class="grand-total">
                        <td colspan="2">
                            <div class="amount-in-words">
                                <span>In Words:</span>
                                <strong>
                                    {{ NumberHelper::amountInWords($subtotal) }} Taka Only
                                </strong>
                            </div>
                        </td>
                    </tr>


                </table>
            </div>
        </td>
    </tr>
</table>
