<?php

namespace App\Services\Order;

use App\Enums\AutomationMode;
use App\Enums\Fraud\FraudScoreType;
use App\Jobs\CheckOrderFraud;
use App\Models\AutomationSetting;
use App\Models\CourierProvider;
use App\Models\Order;

class OrderAutomationService
{
    /**
     * Get the global automation configuration.
     */
    public function settings(): ?AutomationSetting
    {
        return AutomationSetting::query()
            ->where('scope', 'global')
            ->first();
    }

    public function isAutomaticModeEnabled(): bool
    {
        return $this->settings()?->mode === AutomationMode::AUTOMATIC;
    }

    public function shouldRunFraudCheck(): bool
    {
        $settings = $this->settings();

        return $settings !== null
            && $settings->mode === AutomationMode::AUTOMATIC
            && $settings->auto_fraud_check;
    }

    public function shouldAutoConfirmOrders(): bool
    {
        $settings = $this->settings();

        return $settings !== null
            && $settings->mode === AutomationMode::AUTOMATIC
            && $settings->auto_confirm_orders;
    }

    public function shouldAutoBookCourier(): bool
    {
        $settings = $this->settings();

        if (
            ! $settings
            || $settings->mode !== AutomationMode::AUTOMATIC
            || ! $settings->auto_book_courier
            || ! $settings->active_courier_provider_id
        ) {
            return false;
        }

        return CourierProvider::query()
            ->whereKey($settings->active_courier_provider_id)
            ->where('is_enabled', true)
            ->where('is_available', true)
            ->exists();
    }

    public function activeProvider(): ?CourierProvider
    {
        $settings = $this->settings();

        if (! $settings?->active_courier_provider_id) {
            return null;
        }

        return CourierProvider::query()
            ->whereKey($settings->active_courier_provider_id)
            ->where('is_enabled', true)
            ->where('is_available', true)
            ->first();
    }

    /**
     * Determine whether a fraud result needs manual review.
     *
     * Threshold is a fraud-risk percentage, not a delivery-success rate.
     */
    public function requiresManualFraudReview(
        ?float $score,
        ?FraudScoreType $scoreType,
    ): bool {
        $settings = $this->settings();

        // Missing settings or an unknown score should fail safely.
        if (! $settings || $score === null || $scoreType === null) {
            return true;
        }

        $fraudRisk = match ($scoreType) {
            FraudScoreType::FRAUD_RISK => $score,
            FraudScoreType::DELIVERY_SUCCESS => 100 - $score,
        };

        // Invalid provider results should not be auto-approved.
        if ($fraudRisk < 0 || $fraudRisk > 100) {
            return true;
        }

        return $fraudRisk >= $settings->fraud_review_threshold;
    }

    public function scheduleFraudCheck(Order $order): bool
    {
        if (! $this->shouldRunFraudCheck()) {
            return false;
        }

        CheckOrderFraud::dispatch($order->id);

        return true;
    }
}
