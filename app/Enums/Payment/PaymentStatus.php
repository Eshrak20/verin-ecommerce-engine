<?php

namespace App\Enums\Payment;

enum PaymentStatus: string
{
    case UNPAID = 'unpaid';
    case PENDING = 'pending';
    case PAID = 'paid';
    case FAILED = 'failed';
    case CANCELLED = 'cancelled';
    case PARTIALLY_REFUNDED = 'partially_refunded';
    case REFUNDED = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::UNPAID => 'Unpaid',
            self::PENDING => 'Pending',
            self::PAID => 'Paid',
            self::FAILED => 'Failed',
            self::CANCELLED => 'Cancelled',
            self::PARTIALLY_REFUNDED => 'Partially Refunded',
            self::REFUNDED => 'Refunded',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::UNPAID => 'gray',
            self::PENDING => 'warning',
            self::PAID => 'success',
            self::FAILED, self::CANCELLED => 'danger',
            self::PARTIALLY_REFUNDED => 'warning',
            self::REFUNDED => 'info',
        };
    }
}