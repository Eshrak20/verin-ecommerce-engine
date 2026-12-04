<?php

namespace App\Services\Payment;

use App\Enums\Order\PaymentMethod;
use App\Models\Payment;
use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SslcommerzValidationService
{
    public function validate(
        Payment $payment,
        string $validationId,
        IntegrationSettingsService $settings,
    ): array {
        if ($payment->gateway !== 'sslcommerz') {
            throw new RuntimeException(
                'This payment does not belong to SSLCOMMERZ.'
            );
        }

        if ($payment->payment_method !== PaymentMethod::SSLCOMMERZ) {
            throw new RuntimeException(
                'This payment method is not SSLCOMMERZ.'
            );
        }

        if (blank($validationId)) {
            throw new RuntimeException(
                'SSLCOMMERZ validation ID is missing.'
            );
        }

        $storeId = $settings->sslcommerzStoreId();
        $storePassword = $settings->sslcommerzStorePassword();
        $sandbox = $settings->sslcommerzSandbox();

        if (blank($storeId) || blank($storePassword)) {
            throw new RuntimeException(
                'SSLCOMMERZ credentials are not configured.'
            );
        }

        $baseUrl = $sandbox
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';

        $response = Http::acceptJson()
            ->timeout(15)
            ->retry(2, 300, throw: false)
            ->get(
                $baseUrl . '/validator/api/validationserverAPI.php',
                [
                    'val_id' => $validationId,
                    'store_id' => $storeId,
                    'store_passwd' => $storePassword,
                    'v' => 1,
                    'format' => 'json',
                ],
            );

        if (!$response->successful()) {
            Log::error('SSLCOMMERZ validation API error', [
                'http_status' => $response->status(),
                'response_body' => mb_substr($response->body(), 0, 2000),
                'sandbox' => $sandbox,
                'transaction_id' => $payment->transaction_id,
                'validation_id' => $validationId,
            ]);

            // Use the merchant transaction query only for server-side errors.
            if ($response->serverError()) {
                Log::warning('Falling back to SSLCOMMERZ transaction query.', [
                    'transaction_id' => $payment->transaction_id,
                    'validation_id' => $validationId,
                ]);

                return $this->validateBySessionKey(
                    payment: $payment,
                    validationId: $validationId,
                    settings: $settings,
                );
            }

            throw new RuntimeException(
                'SSLCOMMERZ validation endpoint returned HTTP ' . $response->status()
            );
        }
        $result = $response->json();

        if (!is_array($result)) {
            throw new RuntimeException(
                'Invalid SSLCOMMERZ validation response.'
            );
        }

        /*
         * Only accepted gateway validation statuses are allowed.
         */
        if (
            !in_array(
                strtoupper((string) ($result['status'] ?? '')),
                ['VALID', 'VALIDATED'],
                true,
            )
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ did not validate this transaction.'
            );
        }

        /*
         * Verify the transaction ID.
         */
        $gatewayTransactionId = (string) ($result['tran_id'] ?? '');

        if (
            blank($gatewayTransactionId)
            || !hash_equals(
                (string) $payment->transaction_id,
                $gatewayTransactionId,
            )
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ transaction ID does not match.'
            );
        }

        /*
         * Verify the validation ID returned by the gateway.
         */
        $gatewayValidationId = (string) ($result['val_id'] ?? '');

        if (
            blank($gatewayValidationId)
            || !hash_equals($validationId, $gatewayValidationId)
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ validation ID does not match.'
            );
        }

        /*
         * Verify the payment amount.
         *
         * Compare integer minor units instead of floating-point values.
         */
        $gatewayAmount = $this->toMinorUnits(
            $result['amount'] ?? null
        );

        $paymentAmount = $this->toMinorUnits(
            $payment->amount
        );

        if ($gatewayAmount !== $paymentAmount) {
            throw new RuntimeException(
                'SSLCOMMERZ transaction amount does not match.'
            );
        }

        /*
         * Verify the currency.
         */
        $gatewayCurrency = strtoupper(
            trim((string) ($result['currency'] ?? ''))
        );

        $paymentCurrency = strtoupper(
            trim((string) $payment->currency)
        );

        if (
            blank($gatewayCurrency)
            || $gatewayCurrency !== $paymentCurrency
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ transaction currency does not match.'
            );
        }

        /*
         * Do not allow a different validation ID to replace
         * an already-recorded validation ID.
         */
        if (
            filled($payment->gateway_validation_id)
            && !hash_equals(
                (string) $payment->gateway_validation_id,
                $validationId,
            )
        ) {
            throw new RuntimeException(
                'A different validation ID is already recorded.'
            );
        }

        return $result;
    }

    /**
     * Convert a monetary amount into integer minor units.
     *
     * Example:
     * 388       => 38800
     * 388.00    => 38800
     * 388.50    => 38850
     */
    private function toMinorUnits(string|int|float|null $amount): int
    {
        $amount = trim((string) ($amount ?? ''));

        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $amount)) {
            throw new RuntimeException(
                'Invalid payment amount received from SSLCOMMERZ.'
            );
        }

        [$whole, $fraction] = array_pad(
            explode('.', $amount, 2),
            2,
            '',
        );

        return ((int) $whole * 100)
            + (int) str_pad($fraction, 2, '0');
    }

    public function validateBySessionKey(
        Payment $payment,
        string $validationId,
        IntegrationSettingsService $settings,
    ): array {
        if (
            $payment->gateway !== 'sslcommerz'
            || $payment->payment_method !== PaymentMethod::SSLCOMMERZ
        ) {
            throw new RuntimeException('This payment does not belong to SSLCOMMERZ.');
        }

        if (blank($payment->gateway_session_id)) {
            throw new RuntimeException('SSLCOMMERZ session key is missing.');
        }

        if (blank($validationId)) {
            throw new RuntimeException('SSLCOMMERZ validation ID is missing.');
        }

        $storeId = $settings->sslcommerzStoreId();
        $storePassword = $settings->sslcommerzStorePassword();
        $sandbox = $settings->sslcommerzSandbox();

        if (blank($storeId) || blank($storePassword)) {
            throw new RuntimeException('SSLCOMMERZ credentials are not configured.');
        }

        $baseUrl = $sandbox
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';

        $response = Http::acceptJson()
            ->connectTimeout(10)
            ->timeout(20)
            ->retry(2, 300, throw: false)
            ->get(
                $baseUrl . '/validator/api/merchantTransIDvalidationAPI.php',
                [
                    'sessionkey' => $payment->gateway_session_id,
                    'store_id' => $storeId,
                    'store_passwd' => $storePassword,
                    'v' => 1,
                    'format' => 'json',
                ],
            );

        if (!$response->successful()) {
            Log::error('SSLCOMMERZ transaction query failed.', [
                'http_status' => $response->status(),
                'response_body' => mb_substr($response->body(), 0, 2000),
                'transaction_id' => $payment->transaction_id,
            ]);

            throw new RuntimeException(
                'SSLCOMMERZ transaction query returned HTTP ' . $response->status()
            );
        }

        $result = $response->json();

        if (!is_array($result)) {
            throw new RuntimeException('Invalid SSLCOMMERZ transaction query response.');
        }

        if (strtoupper((string) ($result['APIConnect'] ?? '')) !== 'DONE') {
            throw new RuntimeException('SSLCOMMERZ transaction query was not authenticated.');
        }

        if (
            !in_array(
                strtoupper((string) ($result['status'] ?? '')),
                ['VALID', 'VALIDATED'],
                true,
            )
        ) {
            throw new RuntimeException('SSLCOMMERZ transaction is not valid.');
        }

        // Verify the session key.
        if (
            !hash_equals(
                (string) $payment->gateway_session_id,
                (string) ($result['sessionkey'] ?? ''),
            )
        ) {
            throw new RuntimeException('SSLCOMMERZ session key does not match.');
        }

        // Verify the merchant transaction ID.
        if (
            !hash_equals(
                (string) $payment->transaction_id,
                (string) ($result['tran_id'] ?? ''),
            )
        ) {
            throw new RuntimeException('SSLCOMMERZ transaction ID does not match.');
        }

        // Verify the callback validation ID.
        if (
            !hash_equals(
                $validationId,
                (string) ($result['val_id'] ?? ''),
            )
        ) {
            throw new RuntimeException('SSLCOMMERZ validation ID does not match.');
        }

        // Verify the amount.
        if (
            $this->toMinorUnits($result['amount'] ?? null)
            !== $this->toMinorUnits($payment->amount)
        ) {
            throw new RuntimeException('SSLCOMMERZ transaction amount does not match.');
        }

        /*
         * SSLCOMMERZ returned an empty currency_type in your actual
         * sandbox response. Your checkout initialization sends BDT.
         *
         * If the gateway does return a currency, it must match.
         * If it is empty, only allow the locally configured BDT payment.
         */
        $paymentCurrency = strtoupper(trim((string) $payment->currency));
        $gatewayCurrency = strtoupper(trim((string) ($result['currency_type'] ?? '')));

        if ($gatewayCurrency !== '') {
            if ($gatewayCurrency !== $paymentCurrency) {
                throw new RuntimeException('SSLCOMMERZ transaction currency does not match.');
            }
        } elseif ($paymentCurrency !== 'BDT') {
            throw new RuntimeException(
                'SSLCOMMERZ did not return a currency type for this transaction.'
            );
        }

        // Normalize the transaction-query response for the existing confirmation service.
        $result['currency'] = $gatewayCurrency ?: $paymentCurrency;
        $result['val_id'] = (string) $result['val_id'];
        $result['verification_source'] = 'merchant_transaction_query';

        Log::info('SSLCOMMERZ transaction verified through session query.', [
            'transaction_id' => $payment->transaction_id,
            'validation_id' => $validationId,
            'amount' => $result['amount'],
            'currency' => $result['currency'],
            'risk_level' => $result['risk_level'] ?? null,
        ]);

        return $result;
    }
}
