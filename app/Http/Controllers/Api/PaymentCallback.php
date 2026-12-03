<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\PromoSoloBroadcastMessageJob;
use App\Models\AccessToken;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMode;
use App\Models\PaymentRequest;
use App\Models\PromoSolo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * @tags 03. Payment Callback
 */
class PaymentCallback extends Controller
{
    /**
     * Callback.
     */
    public function promo_callback(Request $request, $request_id)
    {
        $validator = Validator::make($request->all(), [
            'data.status' => ['required', 'integer'],
            'data.payment_reference' => ['required', 'string'],
            'data.payment_amount' => ['required', 'numeric'],
            'data.payment_mode' => ['nullable', 'string'],
            'data.external_reference' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            Log::warning('Payment callback rejected: invalid payload', ['payment_request_id' => $request_id]);

            return response()->json(['code' => 422, 'message' => 'Invalid callback payload'], 422);
        }

        $payload = $validator->validated()['data'];

        try {
            $result = DB::transaction(function () use ($payload, $request_id) {
                $paymentRequest = PaymentRequest::whereKey($request_id)->lockForUpdate()->first();

                if (! $paymentRequest) {
                    Log::info('Payment callback ignored: request not found', ['payment_request_id' => $request_id]);

                    return ['status' => 200, 'body' => ['code' => 200, 'message' => 'Ignored']];
                }

                if ((int) $paymentRequest->status === 1) {
                    Log::info('Payment callback ignored: already processed', ['payment_request_id' => $paymentRequest->id]);

                    return ['status' => 200, 'body' => ['code' => 200, 'message' => 'Already processed']];
                }

                if (! hash_equals((string) $paymentRequest->payment_reference, (string) $payload['payment_reference'])) {
                    Log::warning('Payment callback rejected: reference mismatch', ['payment_request_id' => $paymentRequest->id]);

                    return ['status' => 200, 'body' => ['code' => 200, 'message' => 'Reference mismatch']];
                }

                if (abs((float) $payload['payment_amount'] - (float) $paymentRequest->amount) > 0.01) {
                    Log::warning('Payment callback rejected: amount mismatch', [
                        'payment_request_id' => $paymentRequest->id,
                        'expected_amount' => $paymentRequest->amount,
                        'received_amount' => $payload['payment_amount'],
                    ]);

                    return ['status' => 422, 'body' => ['code' => 422, 'message' => 'Amount mismatch']];
                }

                if ((int) $payload['status'] !== 1) {
                    $paymentRequest->status = -1;
                    $paymentRequest->save();

                    Log::info('Payment callback marked failed', ['payment_request_id' => $paymentRequest->id]);

                    return ['status' => 200, 'body' => ['code' => 200, 'message' => 'Failed']];
                }

                $paymentMode = isset($payload['payment_mode'])
                    ? PaymentMode::where('code', $payload['payment_mode'])->first()
                    : null;

                Payment::create([
                    'payment_request_id' => $paymentRequest->id,
                    'order_id' => $paymentRequest->order_id,
                    'payment_mode_id' => $paymentMode?->id ?? 1,
                    'payment_mode_code' => $payload['payment_mode'] ?? null,
                    'payment_reference' => $payload['payment_reference'],
                    'external_reference' => $payload['external_reference'] ?? null,
                    'amount' => $payload['payment_amount'],
                    'status' => 1,
                ]);

                $paymentRequest->status = 1;
                $paymentRequest->external_reference = $payload['external_reference'] ?? null;
                $paymentRequest->payment_mode_id = $paymentMode?->id ?? 1;
                $paymentRequest->payment_mode_code = $payload['payment_mode'] ?? null;
                $paymentRequest->save();

                if ($paymentRequest->customer_id) {
                    (new AccessToken)->createUserLoginAccessToken($paymentRequest->customer_id);
                }

                $order = Order::find($paymentRequest->order_id);

                if ($order) {
                    PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_PAYMENT_SUCCESSFULLY)
                        ->afterCommit();
                }

                Log::info('Payment callback processed', [
                    'payment_request_id' => $paymentRequest->id,
                    'payment_reference' => $paymentRequest->payment_reference,
                ]);

                return ['status' => 200, 'body' => ['code' => 200, 'message' => 'OK']];
            });
        } catch (\Throwable $e) {
            Log::error('Payment callback failed', [
                'payment_request_id' => $request_id,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['code' => 500, 'message' => 'Callback processing failed'], 500);
        }

        return response()->json($result['body'], $result['status']);
    }
}
