<?php

namespace App\Models;

use App\Enums\Fraud\FraudCheckStatus;
use App\Enums\Fraud\FraudScoreType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FraudCheck extends Model
{
    protected $fillable = [
        'order_id',
        'provider',
        'status',
        'score',
        'score_type',
        'delivered_count',
        'returned_count',
        'requires_review',
        'provider_reference',
        'result',
        'error_message',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => FraudCheckStatus::class,
            'score_type' => FraudScoreType::class,
            'score' => 'decimal:2',
            'delivered_count' => 'integer',
            'returned_count' => 'integer',
            'requires_review' => 'boolean',
            'result' => 'array',
            'checked_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}