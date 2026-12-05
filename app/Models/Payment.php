<?php

namespace App\Models;

use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'payment_method',
        'status',
        'gateway',
        'transaction_id',
        'gateway_session_id',
        'gateway_validation_id',
        'amount',
        'currency',
        'gateway_response',
        'checkout_url',
        'paid_at',
        'failed_at',
        'manual_review_required',
        'manual_review_reason',
        'manual_review_notes',
        'manual_reviewed_at',
        'manual_reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_method' => PaymentMethod::class,
            'status' => PaymentStatus::class,
            'amount' => 'decimal:2',
            'gateway_response' => 'array',
            'paid_at' => 'datetime',
            'failed_at' => 'datetime',
            'manual_review_required' => 'boolean',
            'manual_reviewed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function manualReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manual_reviewed_by');
    }
}
