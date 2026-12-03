<?php

namespace App\Models;

use App\Supports\ApiRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Payment extends Model
{
    use ApiRequest;
    protected $guarded = [];


    public function paymentMode()
    {
        return $this->belongsTo(PaymentMode::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function refundedBy()
    {
        return $this->belongsTo(User::class, 'refunded_by');
    }

    public function refundSuccess()
    {
        return $this->hasOne(RefundRequest::class, 'model_ids', 'id')->where('type', 'PAYMENT')->where('pay_server_refund_status', 1);
    }

    public function refund(string $refund_reason = null)
    {

        $get_access_token = Http::post(env('IDS_HOST') . '/oauth/token', [
            'grant_type' => 'client_credentials',
            'client_id' => env('IDS_CLIENT_CREDENTIAL_CLIENT_ID'),
            'client_secret' => env('IDS_CLIENT_CREDENTIAL_SECRET'),
            'udid' => 'lms_app'
        ]);

        if ($get_access_token->failed()) {
            throw new \Exception('Failed to get access token');
        }

        $get_ids_id = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $get_access_token['access_token']
        ])->get(env('IDS_HOST') . '/api/login/check_user', [
            "phone_no" => $this->order->customer_phone_no
        ]);

        if ($get_ids_id->ok()) {
            $qbayar_ids_id = $get_ids_id['data']['id'];
        } else {
            throw new \Exception('Phone number not a wallet user');
        }

        $tax_rate = env('TAX_RATE', 8);
        $tax_amount = round($this->amount * ($tax_rate / 100), 2);
        $subtotal = round($this->amount - $tax_amount, 2);

        $refundRequest = RefundRequest::create([
            'type' => 'PAYMENT',  // Assuming this is an item-based refund
            'status' => 0,  // Pending status
            'model_ids' => $this->id,
            'order_id' => $this->order->id,
            'customer_id' => $this->order->customer_id,
            'customer_phone_no' => $this->order->customer_phone_no,
            'refund_amount_wo_tax' => $subtotal,
            'refund_tax_amount' => $tax_amount,
            'refund_amount_w_tax' => $this->amount,
            'remarks' => "Payment ID: " . $this->id . " | Order Number: " . $this->order->order_number,
        ]);


        Log::info('INITIATE REFUND API TO WALLET');

        $trans_reference = '0000-' . now()->format('YmdHisuv') . random_numbers(5);

        $datas = [
            'merchant_id' => env('WALLET_MERCHANT_ID', 2),
            'data' => [
                [
                    "name" => $this->order->customer_name,
                    "qb_user_id" => $qbayar_ids_id,
                    "phone_no" => $this->order->customer_phone_no,
                    "receipt_no" => $this->order->order_number . '-' . $refundRequest->id,
                    "amount" => $this->amount,
                    "fee" => 0,
                    "topup_amount" => $this->amount,
                    "trans_reference" => $trans_reference,
                    "fcm_msg" => 'Blueshark has refunded RM' . number_format($this->amount, 2) . ' into your eWallet (' . $this->order->customer_phone_no . ') for order number ' . $this->order->order_number .
                        PHP_EOL . '(Refund ID: ' .  $refundRequest->id . ')'
                ]
            ]
        ];
        Log::info($datas);

        $refund = $this->callApiWalletClient('api/v7/refund_to_wallet', ['json' => $datas], 'POST', true);
        $refund_result = json_decode(json_encode($refund), true)['original'];

        Log::info("===== REFUND RESPONSE =====");
        Log::info($refund_result);

        if ($refund_result['code'] != 200) {
            Log::error("===== REFUND ERROR RESPONSE =====");
            throw new \Exception($refund_result['message']);
            return;
        }

        foreach ($refund_result['data']['topup_success'] as $success_item) {
            $refundRequest->pay_server_refund_id = $refund_result['data']['refund_id'];
            $refundRequest->status = 1;
            $refundRequest->pay_server_refund_status = 1;
            $refundRequest->pay_server_refund_trans_reference = $success_item['trans_reference'];
            $refundRequest->save();

            $this->status = -1;
            $this->refunded_by = Auth::user()->id;
            $this->refunded_at = now();
            $this->refund_reason = $refund_reason;
            $this->save();
        }

        foreach ($refund_result['data']['topup_failures'] as $failure_item) {
            $refundRequest->pay_server_refund_id = $refund_result['data']['refund_id'];
            $refundRequest->pay_server_refund_status = -1;
            $refundRequest->status = -1;
            $refundRequest->save();

            throw new \Exception($failure_item['remark']);

            return;
        }


        $this->update(
            [
                'refunded_by' => Auth::user()?->id,
                'refunded_at' => now(),
                'refund_reason' => $refund_reason,
            ]
        );

        return;
    }
}
