<?php

namespace App\Livewire\Subscribe;

use App\Models\User;
use App\Models\UserExtension;
use App\Rules\Nric;
use IDS\Login\AccessToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;
use Spatie\LivewireWizard\Components\StepComponent;

class CustomerPage extends StepComponent
{
    public $bearer_token;
    public $user;
    public $country_code;
    public $phone_no;
    public $name;
    public $nric;
    public $email;
    public $ids_id;
    public $ids_hash;

    public $is_user_exist = null;

    public function stepInfo(): array
    {
        return [
            'label' => "Personal Info",
        ];
    }


    public function mount()
    {
        $access_token = new AccessToken;
        $this->bearer_token = $access_token->getClientCredentialAccessToken();
    }

    public function render()
    {
        return view('livewire.subscribe.customer-page');
    }

    public function checkUser($phone_no, $country_code)
    {
        // dd($phone_no, $country_code);
        $this->dispatch('show-loading');
        // try {
        //     $this->validate([
        //         'phone_no' => 'required|numeric',
        //         'country_code' => 'required|numeric'
        //     ]);
        // } catch (\Throwable $th) {
        //     $this->dispatch('hide-loading');
        //     throw $th;
        // }

        try {
            Log::info("===CHECK PHONE NO IN IDS===");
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
                "phone_no" => $phone_no
            ]);

            if ($get_ids_id->ok()) {
                $user = User::where('phone_no', $phone_no)->first();
                if (!$user) {
                    $user = User::create([
                        'name' => $get_ids_id['data']['name'],
                        'phone_no' => $phone_no,
                        'email' => $get_ids_id['data']['email'],
                        'ids_id' => $get_ids_id['data']['id'],
                        'ids_hash' => $get_ids_id['data']['user_hash']
                    ]);
                }

                $this->user = $user;

                $this->phone_no = $user->phone_no;
                $this->country_code = $country_code;
                $this->name = $user->name;
                $this->email = $user->email;
                $this->ids_id = $user->ids_id;
                $this->ids_hash = $user->ids_hash;
                $this->nric = $user->extension?->nric;


                $this->is_user_exist = true;
                $this->dispatch('init-tel-input');
                $this->dispatch('hide-loading');
            } else {
                $this->phone_no = $phone_no;
                $this->country_code = $country_code;
                $this->is_user_exist = false;

                $this->dispatch('init-tel-input');
                $this->dispatch('hide-loading');
            }
        } catch (\Throwable $th) {
            LivewireAlert::title('Error!')
                ->text($th->getMessage())
                ->error()
                ->show();

            $this->dispatch('hide-loading');
        }
    }

    public function storeCustomerInfo()
    {
        $this->dispatch('show-loading');

        try {
            $this->validate([
                'name' => 'required|string',
                'phone_no' => 'required|numeric',
                'nric' => ['required', 'numeric', Rule::unique('user_extensions', 'nric')->ignore($this->user?->extension?->id), new Nric],
                'email' => 'nullable|email'
            ], [
                'name.required' => 'Name is required.',
                'phone_no.required' => 'Phone number is required.',
                'nric.required' => 'NRIC is required.',
                'nric.numeric' => 'NRIC must be numeric.',
                'nric.size' => 'NRIC must be 12 digits.',
                'nric.unique' => 'NRIC already taken.',
                'email.email' => 'Email is invalid.',
            ]);

            $user = User::updateOrCreate(
                [
                    'phone_no' => $this->phone_no,
                ],
                [
                    'name' => $this->name,
                    'phone_no' => $this->phone_no,
                    'email' => $this->email,
                    'ids_id' => $this->ids_id,
                    'ids_hash' => $this->ids_hash,
                ]
            );

            $user->extension()->updateOrCreate(
                [
                    'user_id' => $user->id,
                ],
                [
                    'nric' => $this->nric,
                ]
            );

            $this->user = $user;

            $this->nextStep();
            // $this->dispatch('hide-loading');
        } catch (\Throwable $th) {
            $this->dispatch('hide-loading');

            LivewireAlert::title('Error!')
                ->text($th->getMessage())
                ->error()
                ->show();
        }
    }

    public function checkNric($nric)
    {
        return UserExtension::where('nric', $nric)->exists();
    }
}
