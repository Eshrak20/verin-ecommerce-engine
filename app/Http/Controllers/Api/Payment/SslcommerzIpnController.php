<?php

namespace App\Http\Controllers\Api\Payment;

use App\Http\Controllers\Controller;
use App\Jobs\VerifySslcommerzPayment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SslcommerzIpnController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $validationId = $request->input('val_id');
        $transactionId = $request->input('tran_id');

        if (
            ! is_string($validationId)
            || $validationId === ''
            || ! is_string($transactionId)
            || $transactionId === ''
        ) {
            return response('Invalid notification.', 422);
        }

        $payment = Payment::query()
            ->where('gateway', 'sslcommerz')
            ->where('transaction_id', $transactionId)
            ->first();

        if (! $payment) {
            return response('Payment not found.', 404);
        }

        // Never trust the IPN status alone. The queued job calls the
        // official validation API and compares the transaction details.
        VerifySslcommerzPayment::dispatch(
            $payment->id,
            $validationId,
        )->onQueue('payments');

        return response('Notification received.', 200);
    }
}