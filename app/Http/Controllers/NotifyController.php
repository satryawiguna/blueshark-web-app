<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Receipt;
use App\Models\Subscription;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Jobs\SendDebitNotify;
use App\Models\PaymentRequest;
use App\Models\SubscriptionPaymentRequest;
use App\Models\SubscriptionReceipt;
use PhpParser\Node\Stmt\Switch_;
use App\Jobs\SendSubscribeNotify;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use App\Models\PaymentRequestNotifyLog;

class NotifyController extends Controller
{
    public function enrollment(Request $request,$enrollment_id)
    {
        Log::info('===NOTIFY ENROLLMENT===');
        Log::info($request);

        $enrollment = Enrollment::find($enrollment_id);

        if (!$enrollment) {
            return 'OK';
        }

        DB::beginTransaction();

        try {
            
            // Extract common emandate data and any part-specific data
            $emandate = $request->input('emandate_request');
            $fpx = $request->input('fpx_data');
            $enrp = $request->input('enrp');

            // Check if fpx_data or enrp is provided
            if ($emandate)
            {
                $enrollment->bank_id = $emandate['bank_id'];
                $enrollment->bank_name = $emandate['bank'];
                $enrollment->account_number = $emandate['account_number'];

                switch ($emandate['status']) {
                    case 0:
                        $enrollment->status = Enrollment::STATUS_PENDING;
                        break;
                    case 1:
                        $enrollment->status = Enrollment::STATUS_PROCESSING;
                        break;
                    case 2:
                        $enrollment->status = Enrollment::STATUS_REJECTED;

                        // Find all subs under this enrollment
                        $subs = $enrollment->subscriptions()->get();

                        foreach($subs as $sub)
                        {
                            //update subs to cancel
                            $sub->status = Subscription::STATUS_CANCEL;
                            $sub->save();
                        }
                        
                        break;
                    case 9:
                        $enrollment->status = Enrollment::STATUS_REJECTED;
                        break;
                    default:
                        // Handle default case if needed
                        break;
                }
            } 
            
            if($fpx)
            {
                $enrollment->fpx_code = $fpx['fpx_debitAuthCode'];

                // Find all subs under this enrollment
                $subs = $enrollment->subscriptions()->get();

                if($enrollment->status == Enrollment::STATUS_PROCESSING)
                {
                    foreach($subs as $sub)
                    {
                        //update subs to active
                        $sub->status = Subscription::STATUS_ACTIVE;
                        $sub->save();
                    }
                }
            }

            if($enrp)
            {
                switch($enrp['approval_status'])
                {
                    case 0:
                        $enrollment->status = Enrollment::STATUS_ACTIVE;
                        $enrollment->enrp_record_no = $enrp['record_no'];

                        $subs = $enrollment->subscriptions()->get();

                        foreach($subs as $sub)
                        {
                            //update subs to active
                            $sub->enrollment_status = Subscription::ENROLLMENT_STATUS_ACTIVE;
                            $sub->save();

                            $receipt = new SubscriptionReceipt;
                            $receipt->bill_id = $sub->bill_id;
                            $receipt->bill_code = $sub->bill_code;
                            $receipt->bill_name = $sub->bill_name;
                            $receipt->bill_description = $sub->bill_description;
                            $receipt->bill_amount = 1.00; // enrollment fee
                            $receipt->subscription_payment_request_id = 0;
                            $receipt->payment_reference = $enrp['record_no'];
                            $receipt->save();

                            $receipt->receipt_number = 'BS-'.$receipt->id;
                            $receipt->save();
                        }
                        

                        break;
                    default:
                        $enrollment->status = Enrollment::STATUS_REJECTED;
                        break;
                }
            }

            

            $enrollment->save();

            DB::commit();

            return 'OK';
        } catch (\Exception $e) {

            DB::rollBack();
            Log::error($e->getMessage());
            
            return 'OK';
        }
    }

    public function debit(Request $request,$payment_request_id)
    {
        Log::info('===NOTIFY DEBIT===');
        Log::info($request);

        $paymentRequest = SubscriptionPaymentRequest::find($payment_request_id);

        if (!$paymentRequest) {
            Log::error('Payment Request not found');
            return 'OK';
        }

        DB::beginTransaction();

        try {

            $debit_request = $request->input('debit_request');
            $debit_result = $request->input('debit_result');

            if($debit_request && $debit_result)
            {

                // store all debit result
                $paymentRequest->fpx_response = json_encode($debit_result);
                $paymentRequest->save();

                if($paymentRequest->fpx_payment_reference == $debit_request['payment_reference'])
                {
                    if($debit_result['status'] == '00' || $debit_result['status'] == 'R00')
                    {
                        $paymentRequest->status = SubscriptionPaymentRequest::STATUS_PAID;
                        $paymentRequest->fpx_payment_status = $debit_result['status'];
                        $paymentRequest->save();

                        // Find all subs under this payment request
                        $sub = Subscription::find($paymentRequest->subscribe_id);

                        if($sub)
                        {
                            //check receipt exist
                            $receipt = SubscriptionReceipt::where('subscription_payment_request_id',$paymentRequest->id)->first();

                            if(!$receipt)
                            {
                                $sub->current_bill_cycle = $paymentRequest->bill_cycle_no;
                                $bill_start_at = Carbon::parse($sub->bill_start_at);
                                
                                if ($sub->current_bill_cycle == 1)
                                {
                                    // first payment → prorate until end of this month
                                    $sub->expired_at = $bill_start_at->copy()->endOfMonth();

                                    switch ($sub->bill_cycle) {
                                        case 'MONTHLY':
                                            $sub->expired_at = $bill_start_at->copy()->endOfMonth();
                                            break;
                                        case 'YEARLY':
                                            $sub->expired_at = $bill_start_at->copy()->endOfYear();
                                            break;
                                        default:
                                            // do nothing
                                            break;
                                    }
                                } 
                                else 
                                {
                                    $expired = Carbon::parse($sub->expired_at);

                                    switch ($sub->bill_cycle) {
                                        case 'MONTHLY':
                                            $sub->expired_at = $expired->copy()->addMonthNoOverflow()->endOfMonth();
                                            break;
                                        case 'YEARLY':
                                            $sub->expired_at = $expired->copy()->addYear()->endOfYear();
                                            break;
                                        default:
                                            // do nothing
                                            break;
                                    }
                                }




                                $sub->status = Subscription::STATUS_ACTIVE;
                                $sub->save();

                                $receipt = new SubscriptionReceipt;
                                $receipt->bill_id = $sub->bill_id;
                                $receipt->bill_code = $sub->bill_code;
                                $receipt->bill_name = $sub->bill_name;
                                $receipt->bill_description = $sub->bill_description;
                                $receipt->bill_amount = $debit_result['amount'];
                                $receipt->subscription_payment_request_id = $paymentRequest->id;
                                $receipt->payment_reference = $paymentRequest->fpx_payment_reference;
                                $receipt->save();

                                $receipt->receipt_number = 'BS-'.$receipt->id;
                                $receipt->save();
                            }
                            else
                            {
                                Log::info('Receipt already exist');
                            }

                            
                        }

                        DB::commit();
                        // SendDebitNotify::dispatch($sub->id,10,$debit_result);
                        return 'OK';

                    }
                    else
                    {
                        $paymentRequest->status = SubscriptionPaymentRequest::STATUS_FAILED;
                        $paymentRequest->fpx_payment_status = $debit_result['status'];
                        $paymentRequest->save();
                    }
                }
                else
                {
                    $paymentRequest->status = SubscriptionPaymentRequest::STATUS_FAILED;
                    $paymentRequest->remarks = 'Payment reference mismatch';
                    $paymentRequest->save();
                }
            }
            else
            {
                $paymentRequest->status = SubscriptionPaymentRequest::STATUS_FAILED;
                $paymentRequest->remarks = 'Invalid debit request or debit result';
                $paymentRequest->save();
            }

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();
            Log::error($e->getMessage());
            
            return 'OK';
        }

    }

    private static function getReceiptMerchantNextRunningNo($merchant_id)
    {
        $receipt = SubscriptionReceipt::where('merchant_id',$merchant_id)->count();

        return $receipt + 1;
    }

    public function upg(Request $request,$payment_request_id)
    {
        Log::info('===NOTIFY UPG===');
        Log::info($request);
        

        $payment_request = PaymentRequest::find($payment_request_id);

        if(!$payment_request)
        {
            Log::error('Payment Request not found');
            return 'OK';
        }

        //store response into PaymentRequestNotifyLog

        $log = new PaymentRequestNotifyLog;
        $log->payment_request_id = $payment_request->id;
        $log->data = json_encode($request->all());
        $log->save();

        if($request['data']['status'] == 1)
        {
            $payment_request->status = PaymentRequest::STATUS_PAID;    
            $payment_request->upg_trans_ref = $request['data']['payment_reference'];           
            $payment_request->save();

            // Find subs under this payment request
            $sub = Subscription::find($payment_request->subscribe_id);

            if($sub)
            {
                //check receipt exist
                $receipt = Receipt::where('payment_request_id',$payment_request->id)->first();

                if(!$receipt)
                {
                    $sub->current_bill_cycle = $payment_request->bill_cycle_no;
                    $sub->expired_at = Carbon::parse($sub->expired_at)->addMonthNoOverflow();
                    $sub->status = Subscription::STATUS_ACTIVE;
                    $sub->save();

                    $receipt = new Receipt;
                    $receipt->merchant_id = $sub->merchant_id;
                    $receipt->merchant_code = $sub->merchant_code;
                    $receipt->merchant_running_no = self::getReceiptMerchantNextRunningNo($sub->merchant_id);
                    $receipt->bill_id = $sub->bill_id;
                    $receipt->bill_code = $sub->bill_code;
                    $receipt->bill_name = $sub->bill_name;
                    $receipt->bill_description = $sub->bill_description;
                    $receipt->bill_amount = $sub->bill_amount;
                    $receipt->payment_request_id = $payment_request->id;
                    $receipt->payment_reference = $payment_request->upg_trans_ref;
                    $receipt->save();

                    SendDebitNotify::dispatch($sub->id,10,$request['data']);
                }
                else
                {
                    Log::info('Receipt already exist');
                }

                
            }


        }
        elseif($request['data']['status'] == 2 || $request['data']['status'] == 3)
        {
            $payment_request->status = PaymentRequest::STATUS_FAILED;          
            $payment_request->save();
        }

    }

}
