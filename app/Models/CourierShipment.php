<?php

namespace App\Models;

use App\Enums\Delivery\CourierShipmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourierShipment extends Model
{
    protected $fillable = [
        'order_id',
        'courier_provider_id',
        'status',
        'consignment_id',
        'tracking_code',
        'provider_reference',
        'idempotency_key',
        'cod_amount',
        'delivery_charge',
        'provider_response',
        'booked_at',
        'delivered_at',
        'failed_at',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => CourierShipmentStatus::class,
            'cod_amount' => 'decimal:2',
            'delivery_charge' => 'decimal:2',
            'provider_response' => 'array',
            'booked_at' => 'datetime',
            'delivered_at' => 'datetime',
            'failed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function courierProvider(): BelongsTo
    {
        return $this->belongsTo(CourierProvider::class);
    }
}