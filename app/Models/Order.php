<?php

namespace App\Models;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'shipping_address',
        'status',
        'payment_method',
        'payment_status',
        'fraud_check_mode',
        'courier_booking_mode',
        'subtotal',
        'discount_amount',
        'shipping_charge',
        'tax_amount',
        'total_amount',
        'currency',
        'customer_note',
        'admin_note',
        'cancellation_reason',
        'fraud_reviewed_by',
        'confirmed_at',
        'cancelled_at',
        'delivered_at',
        'delivery_area',
        'coupon_id',
        'coupon_code',
    ];

    protected function casts(): array
    {
        return [
            'shipping_address' => 'array',

            'status' => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'fraud_reviewed_at' => 'datetime',

            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_charge' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',

            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fraudReviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fraud_reviewed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(CourierShipment::class);
    }

    public function fraudChecks(): HasMany
    {
        return $this->hasMany(FraudCheck::class);
    }

    public function latestFraudCheck(): HasOne
    {
        return $this->hasOne(FraudCheck::class)->latestOfMany();
    }

    public function latestShipment(): HasOne
    {
        return $this->hasOne(CourierShipment::class)->latestOfMany();
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function couponUsages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }
}
