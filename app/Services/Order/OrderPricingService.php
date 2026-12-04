<?php

namespace App\Services\Order;

use Illuminate\Validation\ValidationException;

class OrderPricingService
{
    public function calculate(
        float $subtotal,
        float $discountAmount,
        float $shippingCharge,
    ): array {
        $discountAmount = round($discountAmount, 2);
        $shippingCharge = round($shippingCharge, 2);

        if ($discountAmount < 0 || $discountAmount > $subtotal) {
            throw ValidationException::withMessages([
                'discount' => 'The discount must be between zero and the subtotal.',
            ]);
        }

        if ($shippingCharge < 0) {
            throw ValidationException::withMessages([
                'shipping_charge' => 'The shipping charge cannot be negative.',
            ]);
        }

        return [
            'subtotal' => round($subtotal, 2),
            'discount_amount' => $discountAmount,
            'shipping_charge' => $shippingCharge,
            'tax_amount' => 0.0,
            'total_amount' => round(
                $subtotal - $discountAmount + $shippingCharge,
                2,
            ),
        ];
    }
}