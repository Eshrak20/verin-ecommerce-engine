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
        'fraud_mode',
        'courier_mode',
        'auto_fraud_check',
        'active_fraud_provider_id',
        'fallback_fraud_provider_id',
        'auto_fraud_fallback_enabled',
        'auto_confirm_orders',
        'auto_customer_order_confirmation_email',
        'auto_admin_order_request_email',
        'auto_admin_order_confirmation_email',
        'admin_order_notification_roles',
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
            'auto_fraud_fallback_enabled' => 'boolean',
            'auto_confirm_orders' => 'boolean',
            'auto_customer_order_confirmation_email' => 'boolean',
            'auto_admin_order_request_email' => 'boolean',
            'auto_admin_order_confirmation_email' => 'boolean',
            'admin_order_notification_roles' => 'array',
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

    public function activeFraudProvider(): BelongsTo
    {
        return $this->belongsTo(FraudProvider::class, 'active_fraud_provider_id');
    }

    public function fallbackFraudProvider(): BelongsTo
    {
        return $this->belongsTo(FraudProvider::class, 'fallback_fraud_provider_id');
    }

    public function fallbackCourierProvider(): BelongsTo
    {
        return $this->belongsTo(
            CourierProvider::class,
            'fallback_courier_provider_id'
        );
    }
}
