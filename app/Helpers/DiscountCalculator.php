<?php

namespace App\Helpers;

class DiscountCalculator
{
    public static function percentage(
        ?float $price,
        ?float $salePrice
    ): ?float {
        if (
            $price === null ||
            $salePrice === null ||
            $price <= 0 ||
            $salePrice >= $price
        ) {
            return null;
        }

        return round((($price - $salePrice) / $price) * 100, 2);
    }
}