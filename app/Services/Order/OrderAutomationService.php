<?php

namespace App\Services\Order;

use App\Enums\AutomationMode;
use App\Enums\Fraud\FraudScoreType;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Jobs\CheckOrderFraud;
use App\Models\AutomationSetting;
use App\Models\CourierProvider;
use App\Models\FraudProvider;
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
            && (($settings->fraud_mode ?? null) === 'automatic'
                || ($settings->fraud_mode ?? null) === null
                && $settings->mode === AutomationMode::AUTOMATIC
                && $settings->auto_fraud_check);
    }

    public function fraudCheckModeForNewOrder(): string
    {
        $settings = $this->settings();

        if (! $settings) {
            return 'manual';
        }

        if (in_array($settings->fraud_mode, ['automatic', 'manual', 'skipped'], true)) {
            return $settings->fraud_mode;
        }

        return $settings->mode === AutomationMode::AUTOMATIC && $settings->auto_fraud_check
            ? 'automatic'
            : 'manual';
    }

    public function courierBookingModeForNewOrder(): string
    {
        $settings = $this->settings();

        if (! $settings) {
            return 'manual';
        }

        return $settings->courier_mode === 'automatic' && $this->activeProvider() !== null
            ? 'automatic'
            : ($settings->courier_mode === 'skipped' ? 'skipped' : 'manual');
    }

    public function shouldAutoConfirmOrders(): bool
    {
        $settings = $this->settings();

        return $settings !== null
            && ($settings->fraud_mode ?? null) === 'automatic'
            && $settings->auto_confirm_orders;
    }

    /** @return array<int, FraudProvider> */
    public function fraudProvidersForCheck(): array
    {
        $settings = $this->settings();

        if (! $settings?->active_fraud_provider_id) {
            return [];
        }

        $ids = array_filter([
            $settings->active_fraud_provider_id,
            $settings->auto_fraud_fallback_enabled
                ? $settings->fallback_fraud_provider_id
                : null,
        ]);

        $providers = FraudProvider::query()
            ->whereIn('id', $ids)
            ->where('is_enabled', true)
            ->where('is_available', true)
            ->get()
            ->keyBy('id');

        return array_values(array_filter([
            $providers->get($settings->active_fraud_provider_id),
            $settings->auto_fraud_fallback_enabled
                ? $providers->get($settings->fallback_fraud_provider_id)
                : null,
        ]));
    }

    public function shouldAutoBookCourier(): bool
    {
        $settings = $this->settings();

        if (
            ! $settings
            || ($settings->courier_mode ?? null) !== 'automatic'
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
        if (
            $order->fraud_check_mode !== 'automatic'
            || ! $this->shouldRunFraudCheck()
        ) {
            return false;
        }

        CheckOrderFraud::dispatch($order->id);

        return true;
    }

    public function shouldAutoConfirmAfterFraud(Order $order): bool
    {
        if (
            $order->payment_method === PaymentMethod::Manual
            && $order->payment_status === PaymentStatus::PENDING
        ) {
            return false;
        }

        return $order->fraud_check_mode === 'automatic'
            && $this->shouldAutoConfirmOrders();
    }
}
