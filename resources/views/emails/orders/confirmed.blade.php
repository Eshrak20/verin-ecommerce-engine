<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Order confirmed</title><style>{!! file_get_contents(resource_path('views/emails/orders/email.css')) !!}</style></head><body><div class="wrapper">
@include('emails.orders.partials.header')
<div class="card">@include('emails.orders.partials.customer', ['eventLabel' => 'Order confirmed', 'heading' => 'Your order is confirmed', 'intro' => 'We have received and confirmed your order. Here is your order summary.']) @include('emails.orders.partials.items') @include('emails.orders.partials.summary')</div>
@include('emails.orders.partials.footer')</div></body></html>
