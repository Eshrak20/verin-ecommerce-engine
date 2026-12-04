<?php

namespace App\Enums;

enum InventoryReservationStatus: string
{
    case RESERVED = 'reserved';
    case RELEASED = 'released';
    case FULFILLED = 'fulfilled';
    case EXPIRED = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::RESERVED => 'Reserved',
            self::RELEASED => 'Released',
            self::FULFILLED => 'Fulfilled',
            self::EXPIRED => 'Expired',
        };
    }
}