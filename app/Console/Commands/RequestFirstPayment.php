<?php

namespace App\Console\Commands;

use Exception;
use App\Models\Subscription;
use App\Models\SubscriptionPaymentRequest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class RequestFirstPayment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:request-first-payment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Request first payment of subscription';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //get subscribe that current bill cycle is 0 and bill_start_at is today

        $subscribes = Subscription::where('enrollment_status',1)->where('current_bill_cycle', 0)->where('status',Subscription::STATUS_ACTIVE)->get();

        foreach ($subscribes as $subscribe)
        {

            //check if got payment request that already created and pending = STATUS_PENDING
            $paymentRequest = SubscriptionPaymentRequest::where('subscribe_id', $subscribe->id)->where('status', SubscriptionPaymentRequest::STATUS_PENDING)->first();

            if($paymentRequest)
            {
                continue;
            }
            //create payment request
            $paymentRequest = new SubscriptionPaymentRequest;
            $paymentRequest->subscribe_id = $subscribe->id;
            $paymentRequest->subscribe_code = $subscribe->code;
            $paymentRequest->bill_code = $subscribe->bill_code;
            $paymentRequest->user_id = $subscribe->user_id;
            $paymentRequest->phone_no = $subscribe->user->phone_no;

            // Prorate calculation: bill_amount / total days in month * remaining days (including today)
            $billStart = $subscribe->bill_start_at;
            $totalDays = $billStart->daysInMonth;
            $remainingDays = $totalDays - $billStart->day + 1; // including today
            $proratedAmount = ($subscribe->bill_amount / $totalDays) * $remainingDays;

            if($subscribe->otp_hash != null) {
                $final_amount = round($proratedAmount, 2);
            } else {
                $final_amount = round($proratedAmount, 2) - 1.00; // add 1 for OTP
            }

            $paymentRequest->amount = $final_amount;

            $paymentRequest->bill_cycle_no = $subscribe->current_bill_cycle + 1;
            $paymentRequest->status = SubscriptionPaymentRequest::STATUS_PENDING;
            $paymentRequest->fpx_payment_reference = 'BS-' . now()->format('YmdHis') . $subscribe->id;
            $paymentRequest->save();

            try {
                // Attempt to get client credentials
                $get_cc = Http::post(env('BPG_HOST').'/oauth/token', [
                    'grant_type' => 'client_credentials',
                    'client_id' => env('BPG_CLIENT_ID'),
                    'client_secret' => env('BPG_CLIENT_SECRET')
                ]);
            
                // Check if the client credentials request was successful
                if (!$get_cc->ok()) {
                    Log::error('Failed to get client credentials');

                    $paymentRequest->remarks = $get_cc;
                    $paymentRequest->status = SubscriptionPaymentRequest::STATUS_FAILED;
                    $paymentRequest->save();

                    continue;
                }
            
                // Attempt to request debit using the obtained token
                $emandate_request = Http::withToken($get_cc['access_token'])
                    ->post(env('BPG_HOST').'/api/emandate/request_debit', [
                        'emandate_no' => $subscribe->enrollment->enrp_record_no,
                        'amount' => $final_amount,
                        'payment_reference' => $paymentRequest->fpx_payment_reference,
                        'notify_url' => env('APP_URL').'/notify/'.$paymentRequest->id.'/debit'
                    ]);
            
                // Check if the debit request was successful
                if (!$emandate_request->ok()) {
                    Log::error('Failed to request debit');

                    $paymentRequest->remarks = $emandate_request;
                    $paymentRequest->status = SubscriptionPaymentRequest::STATUS_FAILED;
                    $paymentRequest->save();

                    continue;
                }
            
            } catch (Exception $e) {
                // Catch any exceptions and handle them
                Log::error($e->getMessage());
            
                $paymentRequest->remarks = $e->getMessage();
                $paymentRequest->status = SubscriptionPaymentRequest::STATUS_FAILED;
                $paymentRequest->save();

                continue;
            }
        }
    }
}
