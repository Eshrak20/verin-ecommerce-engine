<div class="customer-card">
    <div class="eyebrow">{{ $eventLabel ?? 'Order update' }}</div>
    <h1>{{ $heading }}</h1>
    <p>Hello {{ $order->customer_name }},</p>
    <p>{{ $intro }}</p>
    @if (filled($customMessage ?? null))
        <div class="message-box">{{ $customMessage }}</div>
    @endif
</div>
