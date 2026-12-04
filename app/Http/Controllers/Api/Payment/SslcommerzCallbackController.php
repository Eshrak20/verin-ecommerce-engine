<?php

namespace App\Http\Controllers\Api\Payment;

use App\Enums\Order\OrderStatus;
use App\Enums\Payment\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payment\SslcommerzPaymentVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class SslcommerzCallbackController extends Controller
{
    /**
     * Browser success callback.
     *
     * Verify payment immediately and redirect the customer.
     */
    public function success(
        Request $request,
        SslcommerzPaymentVerificationService $verificationService,
    ): RedirectResponse {
        $data = $request->validate([
            'tran_id' => ['required', 'string', 'max:30'],
            'val_id' => ['required', 'string', 'max:50'],
        ]);

        $payment = $this->findPayment($data['tran_id']);

        if (! $payment) {
            return $this->frontendRedirect('/payment/failed', [
                'reason' => 'transaction_not_found',
            ]);
        }

        try {
            $result = $verificationService->verify(
                paymentId: $payment->id,
                validationId: $data['val_id'],
            );

            if ($result['manual_review_required'] ?? false) {
                return $this->frontendRedirect('/payment/processing', [
                    'status' => 'manual_review',
                    'tran_id' => $payment->transaction_id,
                ]);
            }

            $payment->refresh()->load('order');

            if (
                $payment->status === PaymentStatus::PAID
                && $payment->order?->status === OrderStatus::CONFIRMED
            ) {
                return $this->frontendRedirect('/payment/success');
            }

            return $this->frontendRedirect('/payment/processing', [
                'tran_id' => $payment->transaction_id,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return $this->frontendRedirect('/payment/processing', [
                'reason' => 'verification_unavailable',
                'tran_id' => $payment->transaction_id,
            ]);
        }
    }

    /**
     * Server-to-server IPN callback.
     *
     * Verify payment immediately and return JSON to SSLCOMMERZ.
     */
    public function ipn(
        Request $request,
        SslcommerzPaymentVerificationService $verificationService,
    ): JsonResponse {
        $data = $request->validate([
            'tran_id' => ['required', 'string', 'max:30'],
            'val_id' => ['required', 'string', 'max:50'],
        ]);

        $payment = $this->findPayment($data['tran_id']);

        if (! $payment) {
            return response()->json([
                'message' => 'Payment transaction not found.',
                'status' => 'not_found',
            ], 404);
        }

        try {
            $result = $verificationService->verify(
                paymentId: $payment->id,
                validationId: $data['val_id'],
            );

            return response()->json([
                'message' => 'Payment verification completed.',
                'status' => $result['payment_status']
                    ?? $payment->fresh()->status->value,
                'manual_review_required' => $result['manual_review_required'] ?? false,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Payment verification could not be completed.',
                'status' => 'verification_unavailable',
            ], 503);
        }
    }

    /**
     * Browser failure callback.
     */
    public function fail(Request $request): RedirectResponse
    {
        return $this->frontendRedirect('/payment/failed', [
            'reason' => 'payment_failed',
        ]);
    }

    /**
     * Browser cancellation callback.
     */
    public function cancel(Request $request): RedirectResponse
    {
        return $this->frontendRedirect('/payment/cancelled', [
            'reason' => 'payment_cancelled',
        ]);
    }

    /**
     * Find payment by gateway transaction ID.
     */
    private function findPayment(string $transactionId): ?Payment
    {
        return Payment::query()
            ->with('order')
            ->where('gateway', 'sslcommerz')
            ->where('transaction_id', $transactionId)
            ->first();
    }

    /**
     * Redirect customer to frontend.
     */
    private function frontendRedirect(
        string $path,
        array $query = [],
    ): RedirectResponse {
        $frontendUrl = rtrim(
            (string) config('services.frontend.url'),
            '/',
        );

        if (blank($frontendUrl)) {
            throw new \RuntimeException(
                'Frontend URL is not configured.'
            );
        }

        $url = $frontendUrl . $path;

        if ($query !== []) {
            $url .= '?' . http_build_query($query);
        }

        return redirect()->away($url);
    }
}
