<?php

namespace App\Http\Controllers\Api\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Integration\IntegrationSettingsService;
use App\Services\Payment\SslcommerzPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class SslcommerzPaymentController extends Controller
{
    public function initiate(
        Request $request,
        SslcommerzPaymentService $paymentService,
        IntegrationSettingsService $settings,
    ): JsonResponse {
        $validated = $request->validate([
            'payment_id' => ['required', 'integer', 'min:1'],
        ]);

        $user = $request->user();

        // Only allow the authenticated customer to access their own order.
        $payment = Payment::query()
            ->whereKey($validated['payment_id'])
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->getKey());
            })
            ->first();

        if (! $payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found.',
                'data' => null,
            ], 404);
        }

        try {
            $checkoutUrl = $paymentService->initiate(
                $payment,
                $settings,
            );

            return response()->json([
                'success' => true,
                'message' => 'Payment session created successfully.',
                'data' => [
                    'payment_id' => $payment->id,
                    'order_id' => $payment->order_id,
                    'transaction_id' => $payment->fresh()->transaction_id,
                    'checkout_url' => $checkoutUrl,
                ],
            ]);
        } catch (RuntimeException $exception) {
            // Log only the message; never log gateway credentials.
            Log::warning('SSLCOMMERZ payment initiation failed.', [
                'payment_id' => $payment->id,
                'order_id' => $payment->order_id,
                'reason' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
                'data' => null,
            ], 422);
        } catch (Throwable $exception) {
            Log::error('Unexpected SSLCOMMERZ payment initiation error.', [
                'payment_id' => $payment->id,
                'order_id' => $payment->order_id,
                'exception' => $exception::class,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to initiate payment right now.',
                'data' => null,
            ], 500);
        }
    }
}