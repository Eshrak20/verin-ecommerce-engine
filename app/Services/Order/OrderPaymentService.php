<?php

namespace App\Services\Order;

use App\Enums\Order\OrderStatus;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderPaymentService
{
    /**
     * @return array{payment_provider: string, transaction_id: string}
     */
    public function validateManualPayment(array $data): array
    {
        if (is_string($data['transaction_id'] ?? null)) {
            $data['transaction_id'] = strtoupper(trim($data['transaction_id']));
        }

        return Validator::make($data, [
            'payment_provider' => ['required', 'string', Rule::in(array_keys(IntegrationSettingsService::MANUAL_PAYMENT_PROVIDERS))],
            'transaction_id' => ['required', 'string', 'max:64', 'alpha_num:ascii', Rule::unique('payments', 'transaction_id')],
        ])->validate();
    }

    /**
     * @param  array{payment_provider: string, transaction_id: string}|null  $manualPayment
     */
    public function createPayment(
        Order $order,
        PaymentMethod $paymentMethod,
        PaymentStatus $paymentStatus,
        ?array $manualPayment = null,
    ): void {
        try {
            Payment::query()->create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'status' => $paymentStatus,
                'gateway' => match ($paymentMethod) {
                    PaymentMethod::SSLCOMMERZ => 'sslcommerz',
                    PaymentMethod::Manual => $manualPayment['payment_provider'],
                    PaymentMethod::COD => null,
                },
                'transaction_id' => $manualPayment['transaction_id'] ?? null,
                'amount' => $order->total_amount,
                'currency' => $order->currency,
                'manual_review_required' => $manualPayment !== null,
                'manual_review_reason' => $manualPayment !== null ? 'Verify the mobile payment against the receiving account.' : null,
            ]);
        } catch (UniqueConstraintViolationException $exception) {
            if ($manualPayment === null) {
                throw $exception;
            }

            throw ValidationException::withMessages([
                'transaction_id' => 'This transaction ID has already been submitted.',
            ]);
        }
    }

    public function recordInitialStatus(Order $order, int $userId): void
    {
        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'old_status' => OrderStatus::PENDING->value,
            'new_status' => OrderStatus::PENDING->value,
            'changed_by' => null,
            'source' => 'system',
            'note' => 'Order created and awaiting payment verification.',
        ]);
    }
}
