<?php

namespace App\Services\Order;

use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class DeliveryChargeService
{
    /**
     * Calculate one delivery charge per unique product.
     */
    public function calculate(
        Collection $products,
        string $deliveryArea,
    ): float {
        if (! in_array($deliveryArea, [
            'inside_dhaka',
            'outside_dhaka',
        ], true)) {
            throw ValidationException::withMessages([
                'delivery_area' => 'The selected delivery area is invalid.',
            ]);
        }

        $chargeField = $deliveryArea === 'inside_dhaka'
            ? 'inside_dhaka_charge'
            : 'outside_dhaka_charge';

        $totalDeliveryCharge = 0.0;

        foreach ($products->unique('id') as $product) {
            $productDeliveryCharge = $product->deliveryCharge;

            if (! $productDeliveryCharge) {
                continue;
            }

            $productCharge = (float) $productDeliveryCharge->{$chargeField};

            if ($productCharge < 0) {
                throw ValidationException::withMessages([
                    'delivery_area' => 'A product has an invalid delivery charge.',
                ]);
            }

            $totalDeliveryCharge += $productCharge;
        }

        return round($totalDeliveryCharge, 2);
    }
}