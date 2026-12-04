<?php

namespace App\Enums\Order;

enum PaymentMethod: string
{
    case COD = 'cod';
    case SSLCOMMERZ = 'sslcommerz';

    public function label(): string
    {
        return match ($this) {
            self::COD => 'Cash on Delivery',
            self::SSLCOMMERZ => 'SSLCOMMERZ',
        };
    }
}