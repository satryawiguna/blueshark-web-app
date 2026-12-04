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
use Illuminate\Support\Facades\Log;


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
        $data = $request->all();
        Log::debug('Callback Notification');
        Log::debug($data);
        $payment_request = PaymentRequest::find($request_id);

        if (!$payment_request) {
            Log::info('Payment Request not found');
            return;
        }

        //check if the payment request is already processed
        if ($payment_request->status == 1) {
            Log::info('Payment Request already processed');
            return;
        }

        if ($payment_request->payment_reference != $data['data']['payment_reference']) {
            Log::info('Payment Reference does not match');
            return;
        }

        if ($data['data']['status'] == 1) {

            // $promo = PromoSolo::find($payment_request->order_id);

            $payment_mode = PaymentMode::where('code', $data['data']['payment_mode'])->first();

            $payment = Payment::create([
                'payment_request_id' => $payment_request->id,
                'order_id' => $payment_request->order_id,
                'payment_mode_id' => $payment_mode ? $payment_mode->id : 1,
                'payment_mode_code' => $data['data']['payment_mode'],
                'payment_reference' => $data['data']['payment_reference'],
                'external_reference' => $data['data']['external_reference'],
                'amount' => $data['data']['payment_amount'],
            ]);
            // $payment->payment_request_id = $payment_request->id;
            // $payment->customer_id = $order->customer_id;
            // $payment->customer_name = $order->customer_name;
            // $payment->order_id = $order->id;
            // $payment->received_amount_wo_tax = $taxCalculationHelper['total_wo_tax'];
            // $payment->tax_amount = $taxCalculationHelper['tax'];
            // $payment->received_amount = $data['data']['payment_amount'];
            // $payment->payment_type_id = $payment_mode ? $payment_mode->id : 4;
            // $payment->payment_type = $data['data']['payment_mode'];
            // $payment->payment_note = 'PAYMENT-REQUEST-ID:' . $payment_request->id;
            // $payment->cashier_id = $order->cashier_id;
            // $payment->payment_reference = $data['data']['payment_reference'];
            // $payment->upg_external_reference = $data['data']['external_reference'];


            // if (!$order->order_number) {
            //     $order->order_number = generateOrderNumber();
            //     $order->status = 50;
            //     $order->save();
            // }


            if ($payment_request) {
                $payment_request->status = $data['data']['status'];
                $payment_request->external_reference = $data['data']['external_reference'];
                $payment_request->payment_mode_id = $payment_mode ? $payment_mode->id : 1;
                $payment_request->payment_mode_code = $data['data']['payment_mode'];
                $payment_request->save();
            }

            $access_token = new AccessToken();
            // AccessToken::createUserLoginAccessToken($payment_request->customer_id);
            $access_token->createUserLoginAccessToken($payment_request->customer_id);

            $order = Order::find($payment_request->order_id);
            PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_PAYMENT_SUCCESSFULLY);
        } else {
            Log::error('Payment Failed');
            // logger('Firing Payment Result');
            // SendPaymentResult::dispatch();
        }
    }
}
