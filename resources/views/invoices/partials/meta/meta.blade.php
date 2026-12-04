{{-- Bill From & Bill To Information --}}
<table class="meta-table">
    <tr>
        {{-- Bill From (Supplier) --}}
        <td class="meta-col-left">
            <div class="meta-title">Bill From:</div>

            <div class="meta-value">
                {{ $stockEntry->supplier?->name ?? 'N/A' }}
            </div>

            @if ($stockEntry->supplier?->address)
                <div class="meta-secondary">
                    {{ $stockEntry->supplier->address }}
                </div>
            @endif

            @if ($stockEntry->supplier?->phone)
                <div class="meta-secondary">
                    Phone: {{ $stockEntry->supplier->phone }}
                </div>
            @endif
        </td>

        {{-- Spacer Column to create a clean gap --}}
        <td class="meta-col-spacer"></td>

        {{-- Bill To (Your Company) --}}
        <td class="meta-col-right">
            <div class="meta-title">Bill To:</div>

            <div class="meta-value">
                {{ $company['name'] }}
            </div>

            <div class="meta-secondary">
                {{ $company['address'] }}
            </div>

            <div class="meta-secondary">
                Phone: {{ $company['phone'] }}
            </div>
        </td>
    </tr>
</table>