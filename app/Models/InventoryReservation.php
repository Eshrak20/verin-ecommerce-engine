<?php

namespace App\Models;

use App\Enums\InventoryReservationStatus;
use App\Services\Notification\PushNotificationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class InventoryReservation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'variant_id',
        'order_id',
        'quantity',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => InventoryReservationStatus::class,
            'quantity' => 'decimal:3',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (InventoryReservation $reservation): void {
            DB::afterCommit(function () use ($reservation): void {
                app(PushNotificationService::class)->reservationChanged(
                    $reservation->fresh(['variant.product', 'order']) ?? $reservation
                );
            });
        });

        static::updated(function (InventoryReservation $reservation): void {
            if (! $reservation->wasChanged(['status', 'quantity', 'variant_id', 'order_id', 'expires_at'])) {
                return;
            }

            DB::afterCommit(function () use ($reservation): void {
                app(PushNotificationService::class)->reservationChanged(
                    $reservation->fresh(['variant.product', 'order']) ?? $reservation
                );
            });
        });
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class)->withTrashed();
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
