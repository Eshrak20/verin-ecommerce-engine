{{-- Company Header & Invoice Information --}}
<div class="header">
    <table class="header-table">
        <tr>
            {{-- Left Side: Company Info --}}
            <td class="company">
                @if ($company['logo'])
                    {{-- <img src="{{ $company['logo'] }}" alt="{{ $company['name'] }}" class="company-logo"> --}}
                   
                    {{-- Just use for showing faster preview because image loading lately --}}
                    <div class="company-name">
                        {{ $company['name'] }}
                    </div>
                @else
                    <div class="company-name">
                        {{ $company['name'] }}
                    </div>
                @endif

                <div class="company-info">
                    {{ $company['address'] }}<br>
                    Phone: {{ $company['phone'] }}<br>
                    Email: {{ $company['email'] }}
                </div>
            </td>

            {{-- Right Side: PURCHASE INVOICE & Meta Info --}}
            <td class="invoice-title">
                <h1>PURCHASE INVOICE</h1>

                {{-- <div class="status">
                    {{ strtoupper($stockEntry->status ?? 'Received') }}
                </div> --}}

                <div class="header-invoice-meta">
                    <div class="meta-item">
                        <span class="meta-secondary">Reference No:</span>
                        <span class="meta-value">{{ $stockEntry->reference_no }}</span>
                    </div>

                    @if ($stockEntry->challan_no)
                        <div class="meta-item">
                            <span class="meta-secondary">Challan No:</span>
                            <span class="meta-value"><strong>{{ $stockEntry->challan_no }}</strong></span>
                        </div>
                    @endif

                    <div class="meta-item">
                        <span class="meta-secondary">Entry Date:</span>
                        <span class="meta-value">
                            <strong>{{ $stockEntry->entry_date?->format('d M, Y h:i A') }}</strong>
                        </span>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>

<div class="divider"></div>