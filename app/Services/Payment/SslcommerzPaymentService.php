<?php

namespace App\Services\Payment;

use App\Enums\Payment\PaymentStatus;
use App\Models\Payment;
use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class SslcommerzPaymentService
{
    /**
     * @return array{message: string, sandbox: bool}
     */
    public function testConnection(IntegrationSettingsService $settings): array
    {
        $storeId = $settings->sslcommerzStoreId();
        $storePassword = $settings->sslcommerzStorePassword();

        if (! filled($storeId) || ! filled($storePassword)) {
            throw new RuntimeException('SSLCOMMERZ store credentials are not configured.');
        }

        $baseUrl = $settings->sslcommerzSandbox()
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';

        $response = Http::connectTimeout(10)
            ->timeout(20)
            ->get($baseUrl);

        if ($response->serverError()) {
            throw new RuntimeException(
                'SSLCOMMERZ gateway is unavailable (HTTP '.$response->status().').'
            );
        }

        return [
            'sandbox' => $settings->sslcommerzSandbox(),
            'message' => 'SSLCOMMERZ credentials are configured and the gateway is reachable. No payment session was created.',
        ];
    }

    public function initiate(
        Payment $payment,
        IntegrationSettingsService $settings,
    ): string {
        if (! $settings->sslcommerzEnabled()) {
            throw new RuntimeException('SSLCOMMERZ integration is disabled.');
        }

        $payment->loadMissing('order');

        if ($payment->payment_method->value !== 'sslcommerz') {
            throw new RuntimeException('This payment does not use SSLCOMMERZ.');
        }

        if ($payment->status === PaymentStatus::PAID) {
            throw new RuntimeException('This payment has already been paid.');
        }

        $storeId = $settings->sslcommerzStoreId();
        $storePassword = $settings->sslcommerzStorePassword();
        $sandbox = $settings->sslcommerzSandbox();

        if (! $storeId || ! $storePassword) {
            throw new RuntimeException('SSLCOMMERZ credentials are not configured.');
        }

        $order = $payment->order;

        if (! $order) {
            throw new RuntimeException('Payment has no associated order.');
        }

        $amount = round((float) $payment->amount, 2);

        if ($amount < 10 || $amount > 500000) {
            throw new RuntimeException(
                'The payment amount must be between BDT 10 and BDT 500,000.'
            );
        }

        if (strtoupper($payment->currency) !== 'BDT') {
            throw new RuntimeException('This checkout currently supports BDT only.');
        }

        $address = $order->shipping_address ?? [];

        // Persist a unique transaction ID before calling the gateway.
        $transactionId = DB::transaction(function () use ($payment) {
            $locked = Payment::query()
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($locked->status === PaymentStatus::PAID) {
                throw new RuntimeException('This payment has already been paid.');
            }

            // Reuse an existing transaction ID if already initiated.
            if ($locked->transaction_id) {
                return $locked->transaction_id;
            }

            $id = 'SSL'.now()->format('ymdHis').Str::upper(Str::random(8));

            $locked->forceFill([
                'transaction_id' => $id,
                'gateway' => 'sslcommerz',
                'status' => PaymentStatus::PENDING,
            ])->save();

            return $id;
        });

        $baseUrl = $sandbox
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';

        $payload = [
            'store_id' => $storeId,
            'store_passwd' => $storePassword,
            'total_amount' => number_format($amount, 2, '.', ''),
            'currency' => 'BDT',
            'tran_id' => $transactionId,
            'product_category' => 'ecommerce',

            'success_url' => route('payments.sslcommerz.success'),
            'fail_url' => route('payments.sslcommerz.fail'),
            'cancel_url' => route('payments.sslcommerz.cancel'),
            'ipn_url' => route('payments.sslcommerz.ipn'),

            'cus_name' => $order->customer_name,
            'cus_email' => $order->customer_email ?: 'customer@example.com',
            'cus_phone' => $order->customer_phone,
            'cus_add1' => $address['address'] ?? 'Not provided',
            'cus_city' => $address['city'] ?? 'Dhaka',
            'cus_country' => 'Bangladesh',

            'ship_name' => $order->customer_name,
            'ship_add1' => $address['address'] ?? 'Not provided',
            'ship_city' => $address['city'] ?? 'Dhaka',
            'ship_country' => 'Bangladesh',

            // Merchant reference.
            'value_a' => (string) $order->id,
        ];

        $response = Http::asForm()
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout(30)
            ->post($baseUrl.'/gwprocess/v4/api.php', $payload);

        if (! $response->successful()) {
            throw new RuntimeException(
                'SSLCOMMERZ session request failed with HTTP '.$response->status()
            );
        }

        $result = $response->json();

        if (
            ! is_array($result)
            || ($result['status'] ?? null) !== 'SUCCESS'
            || empty($result['GatewayPageURL'])
            || empty($result['sessionkey'])
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ could not create a payment session: '.
                ($result['failedreason'] ?? 'Unknown gateway error.')
            );
        }

        $gatewayUrl = $result['GatewayPageURL'];
        $sessionKey = $result['sessionkey'];

        // Validate the URL before parsing or persisting it.
        if (! is_string($gatewayUrl)) {
            throw new RuntimeException(
                'SSLCOMMERZ returned an invalid checkout URL.'
            );
        }

        $host = parse_url($gatewayUrl, PHP_URL_HOST);
        $scheme = parse_url($gatewayUrl, PHP_URL_SCHEME);

        $allowedHosts = $sandbox
            ? ['sandbox.sslcommerz.com']
            : ['securepay.sslcommerz.com'];

        if (
            $scheme !== 'https'
            || ! in_array($host, $allowedHosts, true)
        ) {
            throw new RuntimeException(
                'SSLCOMMERZ returned an unexpected checkout URL.'
            );
        }

        // Reload the latest payment state before saving the gateway session.
        $payment->refresh();

        if ($payment->status === PaymentStatus::PAID) {
            throw new RuntimeException('This payment has already been paid.');
        }

        // Persist the checkout URL explicitly.
        $payment->forceFill([
            'gateway' => 'sslcommerz',
            'gateway_session_id' => $sessionKey,
            'checkout_url' => $gatewayUrl,
            'gateway_response' => [
                'status' => $result['status'],
                'sessionkey' => $sessionKey,
                'gateway_page_url' => $gatewayUrl,
            ],
        ])->save();

        // Return the URL received from the validated gateway response.
        return $gatewayUrl;
    }
}
