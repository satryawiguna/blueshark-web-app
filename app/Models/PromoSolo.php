<?php

namespace App\Models;

use App\Supports\ApiRequest;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

class PromoSolo extends Model
{
    use ApiRequest, SoftDeletes;

    const NOTI_UPLOAD_MARIICAS = 'blueshark_noti_mariicas';

    const NOTI_MARIICAS_APPROVED = 'blueshark_noti_mariicas_approved';

    const NOTI_MARIICAS_REJECTED = 'blueshark_noti_mariicas_rejected';

    const NOTI_CUSTOMER_HAVE_NO_MARIICAS = 'blueshark_noti_customer_have_no_mariicas';

    const NOTI_CUSTOMER_HAVE_MARIICAS = 'blueshark_noti_customer_have_mariicas';

    const NOTI_PAYMENT_SUCCESSFULLY = 'blueshark_noti_payment_successfully';

    const NOTI_PRE_BOOKING_ORDER_COMPLETED = 'blueshark_noti_pre_booking_order_completed';

    protected $table = 'promo_solo';

    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function productColour()
    {
        return MasterOption::find($this->colour_ids)?->option_value;
    }

    public function whatsapp(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->customer?->phone_no;
            }
        );
    }

    public function paymentAmount(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->order?->paymentAmount() ?? 0;
            }
        );
    }

    public function sendBroadcastMessage(Order $order, $template)
    {
        switch ($template) {
            case 'blueshark_noti_mariicas':
                $datas = $this->dataNotifAfterUploadMariicas($order, $template);
                break;
            case 'blueshark_noti_mariicas_approved':
                $datas = $this->dataNotifMariicasApproved($order, $template);
                break;
            case 'blueshark_noti_mariicas_rejected':
                $datas = $this->dataNotifMariicasRejected($order, $template);
                break;
            case 'blueshark_noti_customer_have_no_mariicas':
                $datas = $this->dataNotifCustomerHaveNoMariicas($order, $template);
                break;
            case 'blueshark_noti_payment_successfully':
                $datas = $this->dataNotifPaymentSuccessfully($order, $template);
                break;
            case 'blueshark_noti_pre_booking_order_completed':
                $datas = $this->dataNotifPreBookingOrderCompleted($order, $template);
                break;
            default:
                $datas = [];
                break;
        }

        try {
            Log::info('===Send Notif ('.$template.') === ');
            Log::info($datas);
            $send_notif = $this->callApiBroadcast('api/broadcast/send', ['json' => $datas], 'POST', true);
            Log::info($send_notif);
            $send_notif_result = json_decode(json_encode($send_notif), true);

            if ($send_notif_result) {
                Log::info('===Send Notif Result===: ', $send_notif_result);

                return $send_notif_result;
            }
        } catch (\Throwable $th) {
            Log::info('===Send Notif Error===: ', $th);

            return $th->getMessage();
        }
    }

    public function dataNotifAfterUploadMariicas(Order $order, $template)
    {
        $access_token = AccessToken::where('data->type', 'user_login')->where('data->data->user->id', $order->customer_id)->latest()->first();

        // return $access_token;
        $datas = [
            'type' => 'whatsapp',
            'template_code' => $template,
            'data' => [[
                'phone_no' => $order->customer_phone_no,
                'notify_url' => 'http://localhost',
                'header_parameters' => [[
                    'type' => 'image',
                    'value' => asset('img/soloera.png'),
                ]],
                'button_parameters' => [[
                    'type' => 'text',
                    'value' => "$access_token->token",
                ]],
            ]],
        ];

        return $datas;
    }

    public function dataNotifMariicasApproved(Order $order, $template)
    {
        $access_token = AccessToken::where('data->type', 'user_login')->where('data->data->user->id', $order->customer_id)->latest()->first();

        $datas = [
            'type' => 'whatsapp',
            'template_code' => $template,
            'data' => [[
                'phone_no' => $order->customer_phone_no,
                'notify_url' => 'http://localhost',
                'header_parameters' => [[
                    'type' => 'image',
                    'value' => asset('img/soloera.png'),
                ]],
                'button_parameters' => [[
                    'type' => 'text',
                    'value' => "$access_token->token",
                ]],
            ]],
        ];

        return $datas;
    }

    public function dataNotifMariicasRejected(Order $order, $template)
    {
        $access_token = AccessToken::where('data->type', 'user_login')->where('data->data->user->id', $order->customer_id)->latest()->first();

        $datas = [
            'type' => 'whatsapp',
            'template_code' => $template,
            'data' => [[
                'phone_no' => $order->customer_phone_no,
                'notify_url' => 'http://localhost',
                'header_parameters' => [[
                    'type' => 'image',
                    'value' => asset('img/soloera.png'),
                ]],
                'button_parameters' => [[
                    'type' => 'text',
                    'value' => "$access_token->token",
                ]],
            ]],
        ];

        return $datas;
    }

    public function dataNotifCustomerHaveNoMariicas(Order $order, $template)
    {
        $datas = [
            'type' => 'whatsapp',
            'template_code' => $template,
            'data' => [[
                'phone_no' => $order->customer_phone_no,
                'notify_url' => 'http://localhost',
                'header_parameters' => [[
                    'type' => 'image',
                    'value' => asset('img/soloera.png'),
                ]],
            ]],
        ];

        return $datas;
    }

    public function dataNotifPaymentSuccessfully(Order $order, $template)
    {
        $access_token = AccessToken::where('data->type', 'user_login')->where('data->data->user->id', $order->customer_id)->latest()->first();
        $receipt_url = generatePdfFromGotenberg(
            URL::temporarySignedRoute('order-receipt', now()->addDays(7), ['id' => $order->id])
        );
        Log::info('==== RECEIPT PATH ====');
        Log::info($receipt_url);

        $datas = [
            'type' => 'whatsapp',
            'template_code' => $template,
            'data' => [[
                'phone_no' => $order->customer_phone_no,
                'notify_url' => 'http://localhost',
                'header_parameters' => [[
                    'type' => 'document',
                    'value' => $receipt_url,
                ]],
                'button_parameters' => [[
                    'type' => 'text',
                    'value' => "$access_token->token",
                ]],
            ]],
        ];

        return $datas;
    }

    public function dataNotifPreBookingOrderCompleted(Order $order, $template)
    {
        $datas = [
            'type' => 'whatsapp',
            'template_code' => $template,
            'data' => [[
                'phone_no' => $order->customer_phone_no,
                'notify_url' => 'http://localhost',
                'header_parameters' => [[
                    'type' => 'image',
                    'value' => asset('img/soloera.png'),
                ]],
            ]],
        ];

        return $datas;
    }
}
