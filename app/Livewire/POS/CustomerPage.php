<?php

namespace App\Livewire\POS;

use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;
use Spatie\LivewireWizard\Components\StepComponent;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class CustomerPage extends StepComponent
{
    // use LivewireAlert;

    public $phone_no_query;
    public $customer_name_query;
    public $customers, $customer_list;
    public $selected_customer;

    public $phone_no_new;
    public $country_code;
    public $customer_name_new;
    public $channel;
    public $qr_ids;

    public $unit_test;

    public $addresses = [], $countries;
    public $address_id, $address, $city, $state, $postcode, $country = 'Malaysia', $is_default;
    public $selected_address;

    public $form_address_state;

    public $is_loading_address = false;

    protected $listeners = ['confirmedDeleteAddress', 'cancelledDeleteAddress'];

    public function render()
    {
        return view('livewire.pos.customer-page');
    }

    public function stepInfo(): array
    {
        return [
            'label' => "Customer"
        ];
    }

    public function mount()
    {
        $this->selected_customer = null;

        $get_cc = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post(env('IDS_HOST') . '/oauth/token', [
            'grant_type' => 'client_credentials',
            'client_id' => env('IDS_CLIENT_CREDENTIAL_CLIENT_ID'),
            'client_secret' => env('IDS_CLIENT_CREDENTIAL_SECRET'),
            'udid' => 'posadmin_bersian',
        ]);

        Log::info('===GET IDS CONFIG===');

        if ($get_cc->ok()) {
            $generate_ids_qr = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $get_cc['access_token'],
            ])->post(config('ids.host') . '/api/qr_login/generate_qr', [
                'qr_redirect_id' => env('IDS_QR_REDIRECT_ID'),
                'qr_redirect_url' => env('IDS_QR_REDIRECT_URL') ?? request()->getSchemeAndHttpHost() . '/qr_login/callback',
            ]);

            Log::info('===GENERATE IDS QR===');
            Log::info(json_decode($generate_ids_qr, true));

            if ($generate_ids_qr->failed()) {
                $this->alert('error', __('tenant_message.something_went_wrong'), [
                    'text' => __('tenant_message.please_try_again_later'),
                    'position' => 'center',
                    'timer' => null,
                    'toast' => false,
                ]);
            } else {
                // $ids_sesssion = new IdsQrLoginSession();
                // $ids_sesssion->session_id = $generate_ids_qr['data']['id'];
                // $ids_sesssion->socket_channel = $generate_ids_qr['data']['socket_channel'];
                // $ids_sesssion->expire_at = $generate_ids_qr['data']['expire_at'];
                // $ids_sesssion->save();

                // $this->qr_ids = $generate_ids_qr['data']['qrcode'];
                // $this->channel = $generate_ids_qr['data']['socket_channel'];
            }
        } else {
            $this->alert('error', __('tenant_message.something_went_wrong'), [
                'text' => __('tenant_message.please_try_again_later'),
                'position' => 'center',
                'timer' => null,
                'toast' => false,
            ]);
        }

        if (empty($this->state()->all() ? $this->state()->all()['p-o-s.customer-page']['customers'] : [])) {
            $this->customer_list = User::where('is_active', 1)->get();

            $this->customers = $this->customer_list->toArray();
            // $this->customers = [];
        }

        $this->countries = Country::select('id', 'country_name')
            ->groupBy('id', 'country_name')
            ->get();
    }

    public function updated($name, $value)
    {
        if ($name == 'phone_no_query') {
            // $query = User::with(['addresses', 'extension'])->where('phone_no', 'LIKE', '%' . $value . '%')->where('is_active', 1);
            $query = User::where('phone_no', 'LIKE', '%' . $value . '%')->where('is_active', 1);

            if ($this->customer_name_query != null) {
                $query->where('name', 'LIKE', '%' . $this->customer_name_query . '%');
            }

            $this->customers = $query->get()->toArray();

            $this->phone_no_new = $this->phone_no_query;

            if ($this->phone_no_query != null) {
                if (substr($this->phone_no_query, 0, 1) === '+') {
                    if (substr(str_replace('+', '', $this->phone_no_query), 0, 2) === '60') {
                        $this->country_code = '60';
                        $this->phone_no_new = substr(str_replace('+', '', $this->phone_no_query), 2);
                    } else {
                        $this->phone_no_new = substr(str_replace('+', '', $this->phone_no_query), 0);
                    }
                } else {
                    $this->phone_no_new = $this->phone_no_query;
                }
            }
        }

        if ($name == 'customer_name_query') {
            // $query = User::with(['addresses', 'extension'])->where('name', 'LIKE', '%' . $value . '%')->where('is_active', 1);
            $query = User::where('name', 'LIKE', '%' . $value . '%')->where('is_active', 1);

            if ($this->phone_no_query != null) {
                $query->where('phone_no', 'LIKE', '%' . $this->phone_no_query . '%');
            }

            $this->customer_name_new = $this->customer_name_query;

            $this->customers = $query->get()->toArray();
        }

        if ($name == 'phone_no_new' || $name == 'country_code') {
            $customer = User::with(['addresses', 'extension'])->where('phone_no', $this->country_code . $this->phone_no_new)->first();

            if ($customer) {
                $this->addresses = $customer->addresses->map(function ($address) {
                    return [
                        'address_id' => $address->id,
                        'address' => $address->address,
                        'city' => $address->city,
                        'state' => $address->state,
                        'postcode' => $address->postcode,
                        'country' => $address->country,
                        'is_default' => $address->is_default
                    ];
                })->toArray();

                if (!$this->customer_name_new) {
                    $this->customer_name_new = $customer->name;
                }
                // $this->is_loading_address = false;
            } else {
                $this->addresses = [];
                // $this->is_loading_address = false;
            }

            $this->dispatch('addressesUpdated');
        }
    }

    public function selectCustomer($customer_id)
    {
        $customer = $this->getCustomer($customer_id);

        if ($this->syncCustomerFromIds($customer->phone_no)) {
            // $this->customers = User::with(['addresses', 'extension'])->where('is_active', 1)->get()->toArray();
            // $customer->refresh();
            $customer = $this->getCustomer($customer_id);
        } else {
            Log::info('===SYNC CUSTOMER FAILED===');


            $this->alert('error', __('tenant_message.something_went_wrong'), [
                'text' => __('tenant_message.error_in_syncing_customer'),
                'position' => 'center',
                'timer' => null,
                'toast' => false,
            ]);
            return;
        }

        $this->selected_customer = $customer;
        $this->customers = [];

        $this->nextStep();
    }

    protected function getCustomer($value, $column = 'id')
    {
        // return User::with(['addresses', 'extension'])
        //     ->select('id', 'name', 'email', 'ids_id', 'ids_hash', 'phone_no')
        //     ->where($column, $value)
        //     ->first();

        return User::select('id', 'name', 'email', 'ids_id', 'ids_hash', 'phone_no')
            ->where($column, $value)
            ->first();
    }

    public function renderAddCustomerModal($phone_no = null)
    {
        if ($phone_no != null) {
            $this->phone_no_new = $phone_no;
        }

        if ($this->country_code == '60' && substr(str_replace('+', '', $this->phone_no_new), 0, 2) === '60') {
            $this->phone_no_new = substr(str_replace('+', '', $this->phone_no_new), 2);
        } elseif ($this->country_code == '60' && substr(str_replace('+', '', $this->phone_no_new), 0, 1) === '0') {
            $this->phone_no_new = substr(str_replace('+', '', $this->phone_no_new), 1);
        } else {
            $this->phone_no_new = substr(str_replace('+', '', $this->phone_no_new), 0);
        }

        $this->addresses = [];

        $customer = User::where('phone_no', $this->country_code . $this->phone_no_new)->first();

        if ($customer) {
            $this->addresses = $customer->addresses->map(function ($address) {
                return [
                    'address_id' => $address->id,
                    'address' => $address->address,
                    'city' => $address->city,
                    'state' => $address->state,
                    'postcode' => $address->postcode,
                    'country' => $address->country,
                    'is_default' => $address->is_default
                ];
            })->toArray();

            $this->customer_name_new = $customer->name;
        }

        $this->dispatch('show-add-modal');
        $this->dispatch('telDOMChanged');
    }

    public function closeAddCustomerModal()
    {
        $this->dispatch('close_add_customer_modal');
        $this->dispatch('telDOMChanged');
    }

    // #[On('saving-from-ids')]
    // public function savingCustomerFromIds()
    // {
    //     Log::info('=== Saving Customer ===');

    //     $ids_session = IdsQrLoginSession::where('socket_channel', $this->channel)->first();

    //     Log::info('===SESSION===');
    //     Log::info($ids_session);

    //     $user_data = collect(json_decode($ids_session->user_data))->toArray();

    //     Log::info('===USER DATA===');
    //     Log::info($user_data);


    //     $customer = $this->getCustomer($user_data['phone_no'], 'phone_no');

    //     if (!$customer) {
    //         $customer = new User();
    //     }

    //     $naked_phone_no = str_replace('+', '', $user_data['phone_no']);

    //     $customer->name = $user_data['name'];
    //     // $customer->email = $user_data['email'];
    //     // $customer->phone = $user_data['phone_no'];
    //     $customer->phone_no = $user_data['phone_no'];
    //     $customer->is_active = 1;
    //     $customer->save();

    //     $this->selected_customer = $customer;

    //     $this->nextStep();
    // }

    public function addNewCustomer()
    {
        if ($this->country_code == '60' && substr(str_replace('+', '', $this->phone_no_new), 0, 2) === '60') {
            $this->phone_no_new = substr(str_replace('+', '', $this->phone_no_new), 2);
        } elseif ($this->country_code == '60' && substr(str_replace('+', '', $this->phone_no_new), 0, 1) === '0') {
            $this->phone_no_new = substr(str_replace('+', '', $this->phone_no_new), 1);
        } else {
            $this->phone_no_new = substr(str_replace('+', '', $this->phone_no_new), 0);
        }

        $this->validate([
            'country_code' => 'required|starts_with:+',
            'phone_no_new' => 'required|numeric|min:6',
            'customer_name_new' => 'required',
            // 'addresses.*.is_default' => 'required|boolean',
        ]);


        if (count($this->addresses) && !collect($this->addresses)->contains('is_default', true)) {
            $this->alert('error', __('tenant_message.at_least_one_address_default'), [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
            ]);

            return;
        }

        if ($this->unit_test === false) {
            Log::info('===CHECK PHONE NO IN IDS===');

            Log::info('Requesting access token from: ' . env('IDS_HOST') . '/oauth/token');
            $get_access_token = Http::post(env('IDS_HOST') . '/oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => env('IDS_CLIENT_CREDENTIAL_CLIENT_ID'),
                'client_secret' => env('IDS_CLIENT_CREDENTIAL_SECRET'),
                'udid' => 'lms_app',
            ]);

            if ($get_access_token->failed()) {
                $this->alert('error', __('tenant_message.something_went_wrong'), [
                    'text' => __('tenant_message.please_try_again_later'),
                    'position' => 'center',
                    'timer' => null,
                    'toast' => false,
                ]);
            }

            $check_phone_no_in_ids = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $get_access_token['access_token'],
            ])->get(env('IDS_HOST') . '/api/login/check_user', [
                'phone_no' => $this->country_code . $this->phone_no_new,
            ]);
        } else {
            Log::info('Mock IDS registration for unit test purpose');
            $check_phone_no_in_ids = new class {
                public function ok()
                {
                    return true;
                }

                public function __toString()
                {
                    return 'Mock IDS registration for unit test purpose';
                }
            };
        }

        if ($check_phone_no_in_ids->ok()) {
            Log::info('===PHONE NO ALREADY REGISTERED IN IDS===');
            Log::info($check_phone_no_in_ids);

            $customer = $this->getCustomer($this->country_code . $this->phone_no_new, 'phone_no');
            if (!$customer) {
                $customer = new User();
            } else {
                // $customer->addresses()->delete();
            }

            $customer->name = $this->customer_name_new;
            // $customer->email = $this->phone_no_new . '@ids.1cube.id';
            $customer->phone_no = $this->country_code . $this->phone_no_new;
            $customer->is_active = 1;
            $customer->save();

            // $this->customers = User::with(['addresses', 'extension'])->where('is_active', 1)->get()->toArray();
            $this->selected_customer = $customer;

            $this->nextStep();
        } else {
            Log::info('===PHONE NO NOT REGISTERED IN IDS===');
            Log::info($check_phone_no_in_ids);

            $ids_register = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $get_access_token['access_token'],
            ])->post(env('IDS_HOST') . '/api/register/bulk_register', [
                'auto_verify_number' => 0,
                'users' => [
                    [
                        'reference_id' => 1,
                        'display_name' => $this->customer_name_new,
                        'name' => $this->customer_name_new,
                        'country_code' => $this->country_code,
                        'phone_no' => $this->phone_no_new,
                        // 'email' => $this->phone_no_new . '@mail.1cube.id',
                        'password' => '12345678',
                    ],
                ],
            ]);

            if ($ids_register->ok()) {
                Log::info('===REGISTER NEW CUSTOMER OK===');
                Log::info($ids_register);

                // $customer = User::with(['addresses', 'extension'])->where('phone_no', $this->country_code . $this->phone_no_new)->first();
                $customer = $this->getCustomer($this->country_code . $this->phone_no_new, 'phone_no');

                if (!$customer) {
                    $customer = new User();
                }

                $customer->name = $this->customer_name_new;
                // $customer->email = $this->phone_no_new . '@ids.1cube.id';
                $customer->phone_no = $this->country_code . $this->phone_no_new;
                $customer->is_active = 1;
                $customer->save();

                $this->selected_customer = $customer;

                $this->nextStep();
            } else {
                Log::info('===REGISTER NEW CUSTOMER ERROR===');
                Log::info($ids_register);

                $this->alert('error', __('tenant_message.something_went_wrong'), [
                    'text' => __('tenant_message.please_try_again_later'),
                    'position' => 'center',
                    'timer' => null,
                    'toast' => false,
                ]);
            }
        }


        // $address_ids = collect($this->addresses)->whereNotNull('address_id')->pluck('address_id')->toArray();
        // CustomerAddress::where('customer_id', $customer->id)->whereNotIn('id', $address_ids)->delete();

        // foreach ($this->addresses as $data) {
        //     CustomerAddress::updateOrCreate([
        //         'id' => $data['address_id'],
        //         'customer_id' => $customer->id,
        //     ], [
        //         'address' => $data['address'],
        //         'city' => $data['city'],
        //         'state' => $data['state'],
        //         'postcode' => $data['postcode'],
        //         'country' => $data['country'],
        //         'is_default' => $data['is_default'] ?? false,
        //     ]);
        // }

        $this->dispatch('close-add-modal');
    }

    public function clearCustomerName()
    {
        $this->customer_name_new = '';
    }

    private function syncCustomerFromIds($phone_no)
    {
        if ($this->unit_test === true) {
            return true;
        }
        $get_access_token = Http::post(env('IDS_HOST') . '/oauth/token', [
            'grant_type' => 'client_credentials',
            'client_id' => env('IDS_CLIENT_CREDENTIAL_CLIENT_ID'),
            'client_secret' => env('IDS_CLIENT_CREDENTIAL_SECRET'),
            'udid' => 'lms_app',
        ]);

        if ($get_access_token->failed()) {
            $this->alert('error', __('tenant_message.something_went_wrong'), [
                'text' => __('tenant_message.please_try_again_later'),
                'position' => 'center',
                'timer' => null,
                'toast' => false,
            ]);
        }

        $check_phone_no_in_ids = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $get_access_token['access_token'],
        ])->get(env('IDS_HOST') . '/api/login/check_user', [
            'phone_no' => $phone_no,
        ]);

        if ($check_phone_no_in_ids->ok()) {
            // $customer = User::where('phone_no', $phone_no)->first();
            $customer = $this->getCustomer($phone_no, 'phone_no');

            if (!$customer) {
                $customer = new User();
            }

            $customer->ids_id = $check_phone_no_in_ids['data']['id'];
            $customer->name = $check_phone_no_in_ids['data']['name'];
            // $customer->email = $check_phone_no_in_ids['data']['email'];
            $customer->phone_no = $phone_no;
            $customer->is_active = 1;
            $customer->ids_hash = $check_phone_no_in_ids['data']['user_hash'];
            $customer->save();

            // $this->customers = User::with(['addresses', 'extension'])->where('is_active', 1)->get()->toArray();
            $this->selected_customer = $customer;

            return true;
        } else {
            return false;
        }
    }

    // public function mqttReceipt()
    // {
    //     Log::info('===MQTT RECEIPT===');
    //     $storeName = tenant()->name;

    //     $iot_printer = new IotPrinter();

    //     $qrbase64 = 'data:image/png;base64,' . $this->qr_ids;

    //     // Remove the base64 header if it exists
    //     if (strpos($qrbase64, ',') !== false) {
    //         $qrbase64 = explode(',', $qrbase64)[1];
    //     }

    //     // Decode the base64 string
    //     $imageData = base64_decode($qrbase64);

    //     // Save the image temporarily
    //     $tempFilePath = 'temp_qr_register_image.png';
    //     file_put_contents($tempFilePath, $imageData);

    //     // Use QrReader to read the content from the image
    //     $qrcode = new QrReader($tempFilePath);
    //     $qrtext = $qrcode->text(); // Get the text from the QR code

    //     // Display the QR code content
    //     Log::info('The content of the QR code is: ' . $qrtext);

    //     // Remove the temporary file
    //     unlink($tempFilePath);

    //     $qrShape = $iot_printer->GetQRCode(0, 50, $qrtext);

    //     $maxLineLength = 47; // Maximum line width for the printer

    //     // Initialize the receipt content variable
    //     $prtContent = '';

    //     $prtContent .= PHP_EOL;
    //     $prtContent .= PHP_EOL;

    //     $prtContent .= str_repeat('=', $maxLineLength) . PHP_EOL;
    //     $prtContent .= PHP_EOL;
    //     $prtContent .= str_pad(getApplicationName() . ' ' . getBusinessEntity(), $maxLineLength, ' ', STR_PAD_BOTH) . PHP_EOL;
    //     $prtContent .= PHP_EOL;
    //     $prtContent .= $qrShape . PHP_EOL;
    //     $prtContent .= PHP_EOL;
    //     $prtContent .= str_pad(__('tenant_message.scan_to_register') . $storeName, $maxLineLength, ' ', STR_PAD_BOTH) . PHP_EOL;

    //     return $prtContent;
    // }

    // public function print_using_mqtt($is_qr, $content, $printer_cloud_id)
    // {
    //     // -- MQTT PRINT
    //     $mqtt = null;
    //     try {
    //         $mqtt = MQTT::connection();

    //         //            $printer_cloud_id = MasterSettings::where('master_title', 'printer_cloud_id')->first()->master_value;

    //         Log::info('===MQTT start print to printer_id: ' . $printer_cloud_id . '===');

    //         if (!$printer_cloud_id) {
    //             Log::info('...MQTT printer not found');

    //             $this->alert('error', __('tenant_message.printer_not_found'), [
    //                 'text' => __('tenant_message.please_try_again_later'),
    //                 'position' => 'center',
    //                 'timer' => null,
    //                 'toast' => false,
    //             ]);

    //             throw new \Exception('Printer not found');
    //         }

    //         //----------- for testing
    //         // MQTT::publish($printer_cloud_id, $content."\n\n\n");
    //         // MQTT::publish($printer_cloud_id, "abc\n\n\n");
    //         // $mqtt->loop(true, true);
    //     } catch (\Exception $e) {
    //         $this->alert('error', __('tenant_message.something_went_wrong'), [
    //             'text' => __('tenant_message.please_try_again_later'),
    //             'position' => 'center',
    //             'timer' => null,
    //             'toast' => false,
    //         ]);
    //         Log::info($e->getMessage());
    //         return $e->getMessage();
    //     }

    //     //-------------------------------------------------------- Print starts here
    //     try {
    //         // $printer -> setFont(Printer::FONT_A);

    //         Log::info($content);

    //         if ($is_qr) {
    //             $iot_printer = new IotPrinter();

    //             $final_content = $iot_printer->GetReset();
    //             $final_content .= $iot_printer->GetAlignType(1);

    //             $final_content .= $iot_printer->GetQRCode(0, 40, $content);
    //             $final_content .= $iot_printer->GetFontSize(1, 1);
    //             $final_content .= $final_content . $iot_printer->GetCrLf(1);

    //             $final_content .= $iot_printer->CutPaper();
    //         } else {
    //             $final_content = $content;
    //             $final_content .= MQTT_FEED;
    //             $final_content .= MQTT_CUT;
    //         }

    //         // $prtContent = FONT_CH. $prtContent;

    //         $mqtt->publish($printer_cloud_id, (string) $final_content, 1);
    //         $mqtt->loop(true, true);
    //         // $mqtt->publish($printer_cloud_id, "\n\n\n");
    //         // $mqtt->loop(true, true);
    //         // $mqtt->disconnect();

    //         $result = 'OK';

    //         $this->alert('success', __('tenant_message.printing_qr_code'), [
    //             'position' => 'center',
    //             'timer' => 5000,
    //             'toast' => false,
    //             'timerProgressBar' => true,
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::info($e);
    //         $result = $e->getMessage();
    //         $this->alert('error', __('tenant_message.something_went_wrong'), [
    //             'text' => __('tenant_message.please_try_again_later'),
    //             'position' => 'center',
    //             'timer' => null,
    //             'toast' => false,
    //         ]);
    //     } finally {
    //         $mqtt->disconnect();
    //         return $result;
    //     }
    // }

    // public function handlePrinting()
    // {
    //     $iotPrinters = Printers::where('type', 'iot')->where('status', 1)->get();

    //     if ($iotPrinters->count() > 0) {
    //         foreach ($iotPrinters as $iotPrinter) {
    //             $receipt_content = $this->mqttReceipt();
    //             $this->print_using_mqtt(false, $receipt_content, $iotPrinter->cloud_id);
    //         }
    //     } else {
    //         $this->dispatch('printPage');
    //     }
    // }

    // public function resetInputAddressFields()
    // {
    //     $this->address = '';
    //     $this->city = '';
    //     $this->state = '';
    //     $this->postcode = '';
    //     $this->country = 'Malaysia';
    //     $this->is_default = null;

    //     $this->resetErrorBag();
    // }

    // public function addAddress()
    // {
    //     $this->resetInputAddressFields();

    //     $this->form_address_state = 'add';

    //     $this->dispatch('close-add-modal');
    //     $this->dispatch('show-add-address-modal');
    // }

    // public function storeAddress()
    // {
    //     $this->validate([
    //         'address' => 'required',
    //         'postcode' => 'sometimes|numeric',
    //     ]);

    //     $this->is_loading_address = true;

    //     if ($this->is_default != null) {
    //         foreach ($this->addresses as $key => $address) {
    //             $this->addresses[$key]['is_default'] = false;
    //         }
    //     }

    //     $this->addresses[] = [
    //         'address_id' => $this->address_id,
    //         'address' => $this->address,
    //         'city' => $this->city,
    //         'state' => $this->state,
    //         'postcode' => $this->postcode,
    //         'country' => $this->country,
    //         'is_default' => count($this->addresses) > 0 ? $this->is_default : true,
    //     ];

    //     Log::info($this->addresses);

    //     $this->resetInputAddressFields();

    //     $this->dispatch('close-add-address-modal');
    //     $this->dispatch('show-add-modal');

    //     $this->is_loading_address = false;
    // }

    // public function editAddress($index)
    // {
    //     $this->selected_address = $index;

    //     if (!isset($this->addresses[$index])) {
    //         return;
    //     }

    //     $this->address_id = $this->addresses[$index]['address_id'];
    //     $this->address = $this->addresses[$index]['address'];
    //     $this->city = $this->addresses[$index]['city'];
    //     $this->state = $this->addresses[$index]['state'];
    //     $this->postcode = $this->addresses[$index]['postcode'];
    //     $this->country = $this->addresses[$index]['country'];
    //     $this->is_default = $this->addresses[$index]['is_default'];

    //     $this->form_address_state = 'edit';

    //     Log::info($this->addresses[$index]);
    //     Log::info($this->is_default);

    //     $this->dispatch('close-add-modal');
    //     $this->dispatch('show-add-address-modal');
    // }

    // public function updateAddress()
    // {
    //     $this->validate([
    //         'address' => 'required',
    //         'postcode' => 'sometimes|numeric',
    //     ]);

    //     $this->is_loading_address = true;

    //     if ($this->is_default != null) {
    //         foreach ($this->addresses as $key => $address) {
    //             $this->addresses[$key]['is_default'] = false;
    //         }
    //     }

    //     $this->addresses[$this->selected_address] = [
    //         'address_id' => $this->address_id,
    //         'address' => $this->address,
    //         'city' => $this->city,
    //         'state' => $this->state,
    //         'postcode' => $this->postcode,
    //         'country' => $this->country,
    //         'is_default' => $this->is_default,
    //     ];

    //     $this->resetInputAddressFields();

    //     $this->dispatch('close-add-address-modal');
    //     $this->dispatch('show-add-modal');

    //     $this->is_loading_address = false;
    // }

    // public function deleteAddress($index)
    // {
    //     $this->selected_address = $index;
    //     $this->is_loading_address = true;

    //     $this->alert('', __('tenant_message.confirm_delete_address'), [
    //         'position' => 'center',
    //         'timer' => null,
    //         'toast' => false,
    //         'showConfirmButton' => true,
    //         'confirmButtonText' => 'Continue',
    //         'confirmButtonColor' => '#3085d6',
    //         'showCancelButton' => true,
    //         'cancelButtonText' => 'Cancel',
    //         'cancelButtonColor' => '#FF0000',
    //         'onDismissed' => 'cancelledDeleteAddress',
    //         'onConfirmed' => 'confirmedDeleteAddress',
    //     ]);
    // }

    // public function confirmedDeleteAddress()
    // {
    //     if ($this->addresses[$this->selected_address]['is_default'] && count($this->addresses) > 1) {
    //         $this->addresses[0]['is_default'] = true;
    //     }

    //     if (isset($this->addresses[$this->selected_address])) {
    //         unset($this->addresses[$this->selected_address]);
    //     }

    //     $this->addresses = array_values($this->addresses);

    //     $this->is_loading_address = false;
    // }

    // public function cancelledDeleteAddress()
    // {
    //     $this->is_loading_address = false;
    // }
}
