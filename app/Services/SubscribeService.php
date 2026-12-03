<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Subscription;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class SubscribeService
{
    /**
     * Create or reuse a subscription.
     */
    public function Subscription($user, $request)
    {
        $bill = Bill::where('code', $request->bill_code)->first();
        if (!$bill) {
            throw new \Exception('Bill not found');
        }

        // Get OAuth token from QBayar
        $get_cc = Http::post(env('BPG_HOST') . '/oauth/token', [
            'grant_type' => 'client_credentials',
            'client_id' => env('BPG_CLIENT_ID'),
            'client_secret' => env('BPG_CLIENT_SECRET')
        ]);

        if (!$get_cc->ok()) {
            Log::error('Failed to get client credentials: ' . $get_cc->json('message'));
            throw new \Exception('Failed to get client credentials');
        }

        DB::beginTransaction();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('bank_id', $request->bank_id)
            ->active()
            ->first();

        $start_bill_at = now()->addDays($bill->day_count_to_start);

        if ($enrollment) {
            $subscription = $this->createSubscription($user, $bill, $request, $enrollment, $start_bill_at, Subscription::STATUS_PENDING);

            DB::commit();
            Log::info('=== REUSE ENROLLMENT ===');
            Log::info($subscription);

            return ['code' => 'ENROLLMENT_EXIST', 'subscription' => $subscription, 'enrollment' => $enrollment];
        } else {
            // Create enrollment
            $enrollment = new Enrollment();
            $enrollment->user_id = $user->id;
            $enrollment->id_type = $request->id_type;
            $enrollment->id_number = $request->id_number;
            $enrollment->bank_id = $request->bank_id;
            $enrollment->status = Enrollment::STATUS_PENDING;
            $enrollment->save();

            $subscription = $this->createSubscription($user, $bill, $request, $enrollment, $start_bill_at, Subscription::STATUS_PENDING);

            // Call emandate API
            $emandate_request_data = $this->buildEmandatePayload($user, $bill, $request, $subscription, $enrollment);
            $emandate_request = Http::withToken($get_cc['access_token'])->post(env('BPG_HOST') . '/api/emandate', $emandate_request_data);

            if ($emandate_request->ok()) {
                $enrollment->url = $emandate_request->json('data.url');
                $enrollment->payment_reference = $emandate_request->json('data.payment_reference');
                $enrollment->save();
                DB::commit();
                return ['subscription' => $subscription, 'enrollment' => $enrollment];
            } else {
                DB::rollBack();
                Log::error('Failed to create emandate: ' . $emandate_request->json('message'));
                throw new \Exception('Failed to create emandate.');
            }
        }
    }

    /**
     * Create subscription record.
     */
    private function createSubscription($user, $bill, $request, $enrollment, $start_bill_at, $status)
    {
        $subscription = new Subscription();
        $subscription->user_id = $user->id;
        $subscription->enrollment_id = $enrollment->id;
        $subscription->enrollment_status = $enrollment->status;
        $subscription->bill_id = $bill->id;
        $subscription->bill_code = $bill->code;
        $subscription->bill_name = $bill->name;
        $subscription->bill_description = $bill->description;
        $subscription->bill_amount = $bill->amount;
        $subscription->bill_frequency = $bill->frequency;
        $subscription->bill_interval = $bill->interval;
        $subscription->status = $status;
        $subscription->redirect_url = 'localhost';
        $subscription->notify_url = null;
        $subscription->bill_start_at = $start_bill_at;
        $subscription->expired_at = now()->endOfMonth();
        $subscription->save();

        // generate code
        $subscription->code = substr(md5($subscription->id), 0, 8) . '-' .
            substr(md5($subscription->id), 8, 8) . '-' .
            substr(md5($subscription->id), 16, 8) . '-' .
            substr(md5($subscription->id), 24, 8);
        $subscription->save();

        $subscription->redirect_url = route('subscribe.complete', ['subscription_code' => $subscription->code]);
        $subscription->save();

        return $subscription;
    }

    private function buildEmandatePayload($user, $bill, $request, $subscription, $enrollment)
    {
        $payload = [
            'name' => $user->name,
            'id_number' => $request->id_number,
            'id_type' => $request->id_type,
            'phone_no' => ltrim($user->phone_no, '+'),
            'email' => $user->email,
            'amount' => $bill->amount,
            'max_frequency' => '10',
            'frequency' => 'MT',
            'expiry_date' => '2034-12-31',
            'notify_url' => route('notify.enrollment', $enrollment->id),
            'purpose_of_payment' => $bill->name,
            'payment_description' => $bill->description,
            'redirect_url' => $subscription->redirect_url,
            'bank_id' => $request->bank_id
        ];

        Log::info('=== EMANDATE PAYLOAD ===');
        Log::info($payload);

        return $payload;
    }

    public function updateSubscription($subscription, $request)
    {
        $subscription->bill_start_at = Carbon::parse($request->start_at)->addDays($subscription->bill->day_count_to_start);
        $subscription->expired_at = Carbon::parse($request->expired_at);
        $subscription->save();
        return $subscription;
    }

    public function cancelSubscription($subscription)
    {
        $subscription->status = Subscription::STATUS_CANCEL;
        $subscription->save();
        return $subscription;
    }

    public function renewSubscription($subscription)
    {
        if ($subscription->status != Subscription::STATUS_CANCEL || $subscription->expired_at > now()) {
            throw new \Exception('Subscription cannot be renew');
        }
        $subscription->status = Subscription::STATUS_ACTIVE;
        $subscription->expired_at = now();
        $subscription->save();
        return $subscription;
    }

    private function calculateExpiredAt($start_date, $frequency, $interval)
    {
        switch ($frequency) {
            case 'DAY':
                return $start_date->copy()->addDays($interval);
            case 'WEEK':
                return $start_date->copy()->addWeeks($interval);
            case 'MONTH':
                return $start_date->copy()->addMonths($interval);
            case 'YEAR':
                return $start_date->copy()->addYears($interval);
            default:
                return $start_date;
        }
    }
}
