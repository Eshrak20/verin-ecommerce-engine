<?php

namespace App\Models;

use App\Enums\AutomationMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutomationSetting extends Model
{
    protected $fillable = [
        'scope',
        'mode',
        'auto_fraud_check',
        'auto_confirm_orders',
        'auto_book_courier',
        'fraud_review_threshold',
        'active_courier_provider_id',
        'fallback_courier_provider_id',
        'auto_fallback_enabled',
    ];

    protected function casts(): array
    {
        return [
            'mode' => AutomationMode::class,
            'auto_fraud_check' => 'boolean',
            'auto_confirm_orders' => 'boolean',
            'auto_book_courier' => 'boolean',
            'fraud_review_threshold' => 'integer',
            'auto_fallback_enabled' => 'boolean',
        ];
    }

    public function activeCourierProvider(): BelongsTo
    {
        return $this->belongsTo(
            CourierProvider::class,
            'active_courier_provider_id'
        );
    }

    public function fallbackCourierProvider(): BelongsTo
    {
        return $this->belongsTo(
            CourierProvider::class,
            'fallback_courier_provider_id'
        );
    }
}