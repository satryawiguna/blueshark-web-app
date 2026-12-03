<?php

namespace App\Livewire;

use App\Models\Bill;
use App\Models\User;
use App\Models\UserExtension;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Services\SubscribeService;
use IDS\Login\AccessToken;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

class TestSubscribe extends Component
{
    public $bank_list = [];

    public $user;
    public $name;
    public $email;
    public $bill_code;
    public $bank_id;
    public $document_type = 1;
    public $document_number;

    public $bill;

    public $bearer_token;

    public function mount()
    {
        $access_token = new AccessToken;
        $this->bearer_token = $access_token->getClientCredentialAccessToken();

        $this->bill = Bill::first();

        if ($this->bill) {
            $this->bill_code = $this->bill->code;
        }


        if (Auth::check()) {
            $this->user = Auth::user();
            $this->name = $this->user->name;
            $this->email = $this->user->email;
            $this->document_number = $this->user->extension?->nric;
        }

        $this->getBankList();
    }

    public function subscribe()
    {
        $this->dispatch('show-loading');

        try {
            $this->validate([
                'name'            => 'required|string',
                'email'           => [
                    'required',
                    'email',
                    Rule::unique('users', 'email')->ignore($this->user?->id),
                ],
                'bill_code'       => 'required|string',
                'bank_id'         => 'required|string',
                'document_type'   => 'required|integer',
                'document_number' => 'required|string|size:12',
            ]);
        } catch (ValidationException $e) {
            $this->dispatch('hide-loading');
            throw $e;
        }

        $check_nric = $this->checkNRIC($this->document_number);

        if (!$check_nric) {
            $this->dispatch('hide-loading');
            return;
        }

        try {
            $this->user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);

            $service = app(SubscribeService::class);

            $result = $service->Subscription($this->user, (object)[
                'bill_code'     => $this->bill_code,
                'id_type'       => $this->document_type,
                'id_number'     => $this->document_number,
                'bank_id'       => $this->bank_id,
                'redirect_url'  => url('success'), // example
            ]);


            // [2025-08-18 10:45:28] local.INFO: Subscription Result: {"subscription":{"App\\Models\\Subscription":{"user_id":1,"enrollment_id":7,"enrollment_status":0,"bill_id":1,"bill_code":"BS1D0B09","bill_name":"Battery","bill_description":"Monthly Battery","bill_amount":"99.00","bill_frequency":"MONTH","bill_interval":1,"status":0,"redirect_url":"https://berp.test/success","notify_url":null,"bill_start_at":"2025-08-18T02:45:27.938524Z","expired_at":"2025-09-18T02:45:27.938524Z","updated_at":"2025-08-18T02:45:27.000000Z","created_at":"2025-08-18T02:45:27.000000Z","id":2,"code":"c81e728d-9d4c2f63-6f067f89-cc14862c"}},"enrollment":{"App\\Models\\Enrollment":{"user_id":1,"id_type":"1","id_number":"920726105429","bank_id":"TEST0021","status":0,"updated_at":"2025-08-18T02:45:28.000000Z","created_at":"2025-08-18T02:45:27.000000Z","id":7,"url":"https://dev.qbayar.com/emandate/0099-2508181045283BY?auto_submit=1","payment_reference":"0099-2508181045283BY"}}} 
            // redirect to payment url

            return redirect($result['enrollment']['url']);
        } catch (\Exception $e) {
            $this->dispatch('hide-loading');

            LivewireAlert::title('Error!')
                ->text($e->getMessage())
                ->error()
                ->show();

            report($e);
        }
    }

    public function checkNRIC($nric)
    {
        $user_extension = UserExtension::where('nric', $nric)->first();

        if ($user_extension) {
            $this->user = $user_extension->user;

            return true;
        }

        $this->dispatch('show-register-form');

        return false;
    }

    public function saveAndLoginUser($data, $redirect = null)
    {
        $name = $data['name'];
        $phone_no = $data['country_code'] . $data['phone_no'];
        $nric = $data['nric'];
        $email = $data['email'];

        $user = User::where('phone_no', $phone_no)->first();

        if (!$user) {
            $user = User::create([
                'name' => $name,
                'phone_no' => $phone_no,
                'email' => $email,
            ]);

            syncIdsId($this->bearer_token, $phone_no);

            $user->extension()->create([
                'nric' => $nric
            ]);

            $this->user = $user;
        }

        LivewireAlert::title('Successful!')
            ->text('Your account has been successfully registered.')
            ->position('center')
            ->success()
            ->show();

        $this->dispatch('hide-register-form');

        $this->subscribe();
    }

    #[Layout('layouts.subscription')]
    public function render()
    {
        return view('livewire.test-subscribe');
    }

    public function getBankList()
    {
        $get_access_token = Http::post(env('BPG_HOST') . '/oauth/token', [
            'grant_type' => 'client_credentials',
            'client_id' => env('BPG_CLIENT_ID'),
            'client_secret' => env('BPG_CLIENT_SECRET'),
            'udid' => 'apply_bersian'
        ]);

        if ($get_access_token->ok()) {
            $get_bank_list = Http::withToken($get_access_token['access_token'])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ])->get(env('BPG_HOST') . '/api/emandate/list_banks');

            Log::info('=== GET BANK LIST ===');
            Log::info($get_bank_list);

            if ($get_bank_list->ok()) {
                Log::info('=== SUCCESS GET BANK LIST ===');

                $this->bank_list = $get_bank_list['data'];
            }
        }

        // $get_access_token = Http::post(env('QBAYAR_HOST') . '/oauth/token', [
        //     'grant_type' => 'client_credentials',
        //     'client_id' => env('QBAYAR_CLIENT_ID'),
        //     'client_secret' => env('QBAYAR_CLIENT_SECRET'),
        //     'udid' => 'apply_bersian'
        // ]);

        // if ($get_access_token->ok()) {
        //     $get_bank_list = Http::withToken($get_access_token['access_token'])
        //         ->withHeaders([
        //             'Content-Type' => 'application/json',
        //             'Accept' => 'application/json'
        //         ])->get(env('QBAYAR_HOST') . '/api/list_banks');

        //     Log::info('=== GET BANK LIST ===');
        //     Log::info($get_bank_list);

        //     if ($get_bank_list->ok()) {
        //         Log::info('=== SUCCESS GET BANK LIST ===');

        //         $this->bank_list = $get_bank_list['data'];
        //     }
        // }
    }
}
