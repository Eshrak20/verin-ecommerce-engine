<?php

namespace App\Enums\Delivery;

enum CourierShipmentStatus: string
{
    case PENDING = 'pending';
    case BOOKING = 'booking';
    case BOOKED = 'booked';
    case PICKED_UP = 'picked_up';
    case IN_TRANSIT = 'in_transit';
    case DELIVERED = 'delivered';
    case PartiallyDelivered = 'partial_delivered';
    case OnHold = 'hold';
    case FAILED = 'failed';
    case CANCELLED = 'cancelled';
    case RETURNED = 'returned';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::BOOKING => 'Booking',
            self::BOOKED => 'Booked',
            self::PICKED_UP => 'Picked Up',
            self::IN_TRANSIT => 'In Transit',
            self::DELIVERED => 'Delivered',
            self::PartiallyDelivered => 'Partially Delivered',
            self::OnHold => 'On Hold',
            self::FAILED => 'Failed',
            self::CANCELLED => 'Cancelled',
            self::RETURNED => 'Returned',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING, self::BOOKING, self::OnHold => 'warning',
            self::BOOKED, self::PICKED_UP, self::IN_TRANSIT => 'info',
            self::DELIVERED, self::PartiallyDelivered => 'success',
            self::FAILED, self::CANCELLED, self::RETURNED => 'danger',
        };
    }
}
