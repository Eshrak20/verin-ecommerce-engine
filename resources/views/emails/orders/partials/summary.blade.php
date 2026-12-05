<table class="summary">
    <tr><td>Subtotal</td><td class="right">{{ $order->currency }} {{ number_format((float) $order->subtotal, 2) }}</td></tr>
    <tr><td>Discount</td><td class="right">- {{ $order->currency }} {{ number_format((float) $order->discount_amount, 2) }}</td></tr>
    <tr><td>Delivery</td><td class="right">{{ $order->currency }} {{ number_format((float) $order->shipping_charge, 2) }}</td></tr>
    <tr class="total"><td>Total</td><td class="right">{{ $order->currency }} {{ number_format((float) $order->total_amount, 2) }}</td></tr>
</table>
