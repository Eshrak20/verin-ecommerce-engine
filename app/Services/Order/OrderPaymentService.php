<?php

namespace App\Services\Order;

use App\Enums\Order\PaymentMethod;
use App\Enums\Order\OrderStatus;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;

class OrderPaymentService
{
    public function createPayment(
        Order $order,
        PaymentMethod $paymentMethod,
        PaymentStatus $paymentStatus,
    ): void {
        Payment::query()->create([
            'order_id' => $order->id,
            'payment_method' => $paymentMethod,
            'status' => $paymentStatus,
            'gateway' => $paymentMethod === PaymentMethod::SSLCOMMERZ
                ? 'sslcommerz'
                : null,
            'amount' => $order->total_amount,
            'currency' => $order->currency,
        ]);
    }

    public function recordInitialStatus(Order $order, int $userId): void
    {
        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'old_status' => OrderStatus::PENDING->value,
            'new_status' => OrderStatus::PENDING->value,
            'changed_by' => null,
            'source' => 'system',
            'note' => 'Order created and awaiting payment verification.',
        ]);
    }
}