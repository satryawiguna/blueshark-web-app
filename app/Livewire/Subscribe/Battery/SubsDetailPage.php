<?php

namespace App\Livewire\Subscribe\Battery;

use App\Models\Bill;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Js;
use App\Models\Subscription;
use App\Supports\ApiRequest;
use Livewire\Attributes\Layout;
use App\Services\SubscribeService;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Log;
use App\Supports\JavaScriptFunction;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Spatie\LivewireWizard\Components\StepComponent;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

class SubsDetailPage extends StepComponent
{
    use ApiRequest;

    public $bank_list = [];

    public $user;
    public $bill_code;
    public $bank_id;
    public $document_type = 1;
    public $document_number;

    public $subscription_code;

    public $bill;

    protected $listeners = ['sendOtp', 'verificationAlert'];

    public function stepInfo(): array
    {
        return [
            'label' => "Subscription Details",
        ];
    }
    #[Layout('layouts.subscription')]
    public function render()
    {
        return view('livewire.subscribe.battery.subs-detail-page');
    }

    public function mount()
    {

        $this->bill = Bill::first();

        if ($this->bill) {
            $this->bill_code = $this->bill->code;
        }

        if ($this->state()->all() && $this->state()->all()['subscribe.customer-page']['user']) {
            $this->user = User::find($this->state()->all()['subscribe.customer-page']['user']['id']);

            $this->document_number = $this->user->extension?->nric;
        }

        $this->getBankList();

        $this->dispatch('hide-loading');
    }

    public function subscribe()
    {
        $this->dispatch('show-loading');

        try {
            $this->validate([
                'bill_code'       => 'required|string',
                'bank_id'         => 'required|string',
                'document_type'   => 'required|integer',
                'document_number' => 'required|string',
            ]);
        } catch (ValidationException $e) {
            $this->dispatch('hide-loading');
        }

        try {
            $service = app(SubscribeService::class);

            $result = $service->Subscription($this->user, (object)[
                'bill_code'     => $this->bill_code,
                'id_type'       => $this->document_type,
                'id_number'     => $this->document_number,
                'bank_id'       => $this->bank_id,
                'redirect_url'  => url('success'), // example
            ]);

            Log::info('=== Subscription Result ===');
            Log::info($result);

            if($result['code'] == 'ENROLLMENT_EXIST') {

                $this->subscription_code = $result['subscription']['code'];

                $this->dispatch('hide-loading');

                $this->verificationAlert();

                return;
            }


            // [2025-08-18 10:45:28] local.INFO: Subscription Result: {"subscription":{"App\\Models\\Subscription":{"user_id":1,"enrollment_id":7,"enrollment_status":0,"bill_id":1,"bill_code":"BS1D0B09","bill_name":"Battery","bill_description":"Monthly Battery","bill_amount":"99.00","bill_frequency":"MONTH","bill_interval":1,"status":0,"redirect_url":"https://berp.test/success","notify_url":null,"bill_start_at":"2025-08-18T02:45:27.938524Z","expired_at":"2025-09-18T02:45:27.938524Z","updated_at":"2025-08-18T02:45:27.000000Z","created_at":"2025-08-18T02:45:27.000000Z","id":2,"code":"c81e728d-9d4c2f63-6f067f89-cc14862c"}},"enrollment":{"App\\Models\\Enrollment":{"user_id":1,"id_type":"1","id_number":"920726105429","bank_id":"TEST0021","status":0,"updated_at":"2025-08-18T02:45:28.000000Z","created_at":"2025-08-18T02:45:27.000000Z","id":7,"url":"https://dev.qbayar.com/emandate/0099-2508181045283BY?auto_submit=1","payment_reference":"0099-2508181045283BY"}}} 
            // redirect to payment url
            if(isset($result['enrollment']['url'])) {
                return redirect($result['enrollment']['url']);
            }
        } catch (\Exception $e) {
            $this->dispatch('hide-loading');

            LivewireAlert::title('Error!')
                ->text($e->getMessage())
                ->error()
                ->show();

            report($e);
        }
    }

    public function verificationAlert()
    {
        LivewireAlert::title('Verification Required')
            ->withOptions([
                'html' => '
                    <p class="swal2-description">Your OTP will be sent to ' . $this->user->phone_no . '</p>
                    <br />
                    <p class="swal2-subtitle">Please Choose How To Receive It</p>
                    <br />
                    <div id="otp-btns" style="display: flex; gap: 10px; justify-content: center;">
                        <button onclick="Livewire.dispatch(\'sendOtp\', [\'sms\'])" class="btn btn-primary">
                            <i class="fas fa-sms"></i> SMS
                        </button>
                        <button onclick="Livewire.dispatch(\'sendOtp\', [\'whatsapp\'])" class="btn btn-primary" style="background-color: #25d366 !important;">
                            <i class="fab fa-whatsapp"></i> Whatsapp
                        </button>
                    </div>
                ',
                'showCancelButton'   => false,
                'showConfirmButton'  => false,
                'showCloseButton'    => false,
                'allowOutsideClick'  => false,
                'allowEscapeKey'     => false,
            ])
            ->timer(false)
            ->show();
    }

    public function enterOtpAlert()
    {
        LivewireAlert::title('OTP Has Been Sent')
            ->withOptions([
                'input' => 'text',
                'inputPlaceholder' => 'Enter OTP here',
                'footer' => '<button id="request-new-otp" class="btn btn-secondary" disabled>Request New OTP (2:00)</button>',
                'showCancelButton' => false,
                'showConfirmButton' => true,
                'confirmButtonText' => 'Submit OTP',
                'allowOutsideClick'  => false,
                'allowEscapeKey'     => false,
                'timer' => false,

                'didOpen' => <<<'JS'
                    (modal) => {
                        const btn = Swal.getFooter().querySelector('#request-new-otp');
                        if (!btn) return;

                        let seconds = 120; // countdown duration
                        btn.disabled = true;

                        const updateText = () => {
                            const m = Math.floor(seconds / 60);
                            const s = seconds % 60;
                            btn.textContent = `Request New OTP (${m}:${String(s).padStart(2, '0')})`;
                        };

                        updateText();

                        const interval = setInterval(() => {
                            seconds--;
                            updateText();

                            if (seconds < 0) {
                                clearInterval(interval);
                                btn.disabled = false;
                                btn.textContent = 'Request New OTP';

                                btn.addEventListener('click', () => {
                                    Livewire.dispatch('verificationAlert'); // 👈 reopen choice modal
                                }, { once: true });
                            }
                        }, 1000);
                    }
                JS,
            ])
            ->onConfirm('verifyEnrollment')
            ->show();
    }

    public function sendOtp($method)
    {
        Log::info('=== SEND OTP ===');
        Log::info($method);

        //generate 6 digit random number
        $otp = rand(100000, 999999);
        Log::info('=== OTP ===');
        Log::info($otp);

        $subscription = Subscription::where('code', $this->subscription_code)->first();

        $subscription->otp_hash = Hash::make($otp);
        $subscription->save();


        if ($method === 'sms') {
            $datas = [
                "data" => [[
                    "phone_no" => $this->user->phone_no,
                    "default_type" => ["sms"],
                    "fallback_type" => ["sms"],
                    "notify_url" => url('/notify/otp'),
                    "message" => "Your OTP code is " . $otp . ". Requested From Blueshark. Do not share this OTP with anyone."
                ]]
            ];
        } elseif ($method === 'whatsapp') {
            $datas = [
                "data" => [[
                    "template_code" => "otp",
                    "phone_no" => $this->user->phone_no,
                    "default_type" => ["whatsapp"],
                    "fallback_type" => ["whatsapp"],
                    "notify_url" => url('/notify/otp'),
                    "body_parameters" => [[
                        "type" => "text",
                        "value" => (string) $otp,
                    ]],
                    "button_parameters" => [[
                        "type" => "text",
                        "value" => (string) $otp,
                    ]],
                ]]
            ];
        }

        try {
            Log::info($datas);
            $send_notif = $this->callApiBroadcast('api/broadcast/multi-send', ['json' => $datas], 'POST', true);
            Log::info($send_notif);
            $send_notif_result = json_decode(json_encode($send_notif), true);

            if ($send_notif_result) {
                Log::info("===Send Notif Result=== ");
                Log::info($send_notif_result);
            }

        } catch (\Throwable $th) {
            Log::info("===Send Notif Error=== ");
            Log::info($th);
            
            //alert
            LivewireAlert::title('Failed to send OTP using ' . ucfirst($method) . '!')
                ->text('Please try again later.')
                ->error()
                ->show();

            return;
        }

        $this->enterOtpAlert();

    }


    public function verifyEnrollment($data)
    {
        Log::info('=== VERIFY ENROLLMENT ===');
        Log::info($data);

        $subscription = Subscription::where('code', $this->subscription_code)->first();
        $isValid = Hash::check($data['value'], $subscription->otp_hash);

        if ($isValid) {

            $subscription->status = Subscription::STATUS_ACTIVE;
            $subscription->save();

            LivewireAlert::title('OTP Verified Successfully!')
                ->text('Your enrollment has been verified.')
                ->success()
                ->show();

            $this->dispatch('hide-loading');

            //redirect to route("success");
            return redirect()->route('subscribe.complete', ['subscription_code' => $this->subscription_code]);
        } else {
            LivewireAlert::title('Invalid OTP!')
                ->text('Please try again.')
                ->error()
                ->show();

            $this->verificationAlert();
        }
    }


    public function getBankList()
    {
        // $this->dispatch('show-loading');

        try {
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

            $this->dispatch('hide-loading');
        } catch (\Throwable $th) {
            LivewireAlert::title('Failed to get bank list!')
                ->text('Please try again later.')
                ->error()
                ->show();

            $this->dispatch('hide-loading');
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
