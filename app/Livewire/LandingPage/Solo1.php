<?php

namespace App\Livewire\LandingPage;

use App\Helpers\Bpg;
use App\Jobs\PromoSoloBroadcastMessageJob;
use App\Models\AccessToken as ModelsAccessToken;
use App\Models\MasterOption;
use App\Models\Order;
use App\Models\OrderBikeDetails;
use App\Models\OrderExtension;
use App\Models\PaymentMode;
use App\Models\PaymentRequest;
use App\Models\Product;
use App\Models\PromoSolo;
use App\Models\User;
use App\Models\UserExtension;
use App\Rules\Nric;
use App\Spiders\MariiCasSpider;
use Carbon\Carbon;
use chillerlan\QRCode\QRCode as QRCodeQRCode;
use IDS\Login\AccessToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url as AttributesUrl;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use RoachPHP\Roach;
use RoachPHP\Spider\Configuration\Overrides;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// use Jantinnerezo\LivewireAlert\LivewireAlert;

class Solo1 extends Component
{
    use WithFileUploads;

    #[AttributesUrl()]
    public $token;

    #[AttributesUrl()]
    public $upload_marii_cas_method = 'scan';

    public $title;

    public $bearer_token;

    public $promo_solo;

    public $product;

    public $nric;

    public $channel_source = '';

    public $agree_terms;

    public $agree_counter_offer;

    public $has_marii_cas;

    public $marii_cas_qr;

    public $marii_cas_qr_url;

    public $has_upload_marii_cas_qr = false;

    public $payment_modes = [];

    public $payment_request;

    public $payment_request_url;

    public $payment_qr_code;

    public $payable_amount;

    public $vehicle_colours = [];

    public $vehicle_colour = '';

    public $delivery_address;

    public $delivery_state;

    public $delivery_postcode;

    #[Validate('max:5120', message: 'File size should be less than 5MB')]
    public $front_nric;

    public $back_nric;

    public $selfie_capture;

    public $channel_sources = [
        // "Petronas Station",
        // "Petronas Webpage",
        // "Setel Apps",
        // "Maxis Centre",
        // "Maxis / Hotlink Apps",
        'MyMesra website',
        'Setel app',
    ];

    public $product_images = [
        'Lunar White' => 'solo1c_lunar_white.png',
        'Nova Orange' => 'solo1c_nova_orange.png',
        'Nebula Green' => 'solo1c_nebula_green.png',
    ];

    public function mount()
    {
        $this->title = 'SOLO 1';

        if ($this->token) {
            $this->checkAccessToken();
        }

        $access_token = new AccessToken;
        $this->bearer_token = $access_token->getClientCredentialAccessToken();
        $this->product = Product::where('name', Product::PROMO_SOLO_BIKE)->first();
        $this->vehicle_colours = MasterOption::whereIn('id', $this->product->colour_ids)->pluck('option_value', 'id')->toArray();

        if (Auth::check()) {
            $this->promo_solo = PromoSolo::where('customer_id', Auth::user()->id)->first();
            if ($this->promo_solo) {
                $this->has_marii_cas = $this->promo_solo?->has_marii_cas_rebate == 1;
                $this->has_upload_marii_cas_qr = $this->promo_solo->has_upload_marii_cas == 1;
                if (
                    $this->promo_solo->order?->paymentAmount() <= 0 &&
                    ($this->promo_solo->customer_agreement == 1 || $this->promo_solo->accept_counter_offer == 1)
                ) {
                    // if ($this->has_marii_cas && $this->promo_solo->marii_cas_approved == 1) {
                    //     $this->payable_amount = env('PROMO_PAYABLE_AMOUNT', 278);
                    // } elseif ($this->promo_solo->accept_counter_offer == 1) {
                    //     $this->payable_amount = env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999);
                    // }

                    $this->payable_amount = $this->promo_solo->order?->total_w_tax;

                    if ($this->promo_solo->order_id && isset($this->payable_amount)) {
                        $this->payment_request_url = $this->createPaymentRequest($this->payable_amount);
                        if ($this->payment_request_url) {
                            $this->payment_qr_code = base64_encode(QrCode::size(500)->format('png')->generate($this->payment_request_url));
                            $this->payment_modes = PaymentMode::where('is_active', 1)->get()->toArray();
                        }
                        $total_payable = round($this->payable_amount, 2) ?? 0;
                        if ($this->promo_solo->total_payable != $total_payable) {
                            $this->promo_solo->update(['total_payable' => $total_payable]);
                        }
                    }
                }
            }

            $this->nric = Auth::user()->extension?->nric;
        }
    }

    #[Layout('layouts.lp')]
    public function render()
    {
        return view('livewire.landing-page.solo1');
    }

    public function updating($property, $value)
    {
        $loading_props = ['marii_cas_qr', 'front_nric', 'back_nric', 'selfie_capture', 'front_nric', 'back_nric', 'selfie_capture'];

        if (in_array($property, $loading_props)) {
            $this->dispatch('show-loading');
        }
    }

    public function updated($property, $value)
    {
        $loading_props = ['marii_cas_qr', 'front_nric', 'back_nric', 'selfie_capture', 'front_nric', 'back_nric', 'selfie_capture'];

        if (in_array($property, $loading_props)) {
            Log::info('props'.$property);
            $this->dispatch('hide-loading');
        }
    }

    public function checkNric($nric)
    {
        return UserExtension::where('nric', $nric)->exists();
    }

    public function saveAndLoginUser($data, $redirect = null)
    {
        $name = $data['name'];
        $phone_no = $data['country_code'].$data['phone_no'];
        $nric = $data['nric'];
        $email = $data['email'];
        $password = $data['password'];
        $channel_source = $data['channel_source'];

        $validator = Validator::make($data, [
            'name' => 'required',
            'phone_no' => 'required',
            'nric' => ['required', 'unique:user_extensions,nric', new Nric],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'password' => 'required',
            'channel_source' => 'required',
        ]);

        if ($validator->fails()) {
            LivewireAlert::title('Error')
                ->text($validator->errors()->first())
                ->position('center')
                ->error()
                ->show();

            return false;
        }

        $user = User::where('phone_no', $phone_no)->first();

        if (! $user) {
            $user = User::create([
                'name' => $name,
                'phone_no' => $phone_no,
                'email' => $email != '' ? $email : null,
                // 'password' => bcrypt($password)
            ]);

            syncIdsId($this->bearer_token, $phone_no);

            $user->extension()->create([
                'nric' => $nric,
            ]);

            $promo = PromoSolo::updateOrCreate([
                'customer_id' => $user->id,
            ], [
                'channel_source' => $this->channel_source,
                'customer_name' => $user->name,
                'customer_phone_no' => $user->phone_no,
            ]);
        }

        // LivewireAlert::title('Successful!')
        //     ->text('Your account has been successfully registered.')
        //     ->position('center')
        //     ->success()
        //     ->show();

        Auth::login($user);

        return redirect($redirect ?? '/');
    }

    // public function hasMariiCas($value)
    // {
    //     $this->has_marii_cas = $value;

    //     $promo = PromoSolo::where('customer_id', Auth::user()->id)->first();

    //     $promo->has_marii_cas_rebate = $value;
    //     $promo->save();

    //     $this->promo_solo = $promo;

    //     // dd($this->product);

    //     $order_amount = $value == 1 ? ($this->product?->price ?? env('PROMO_PAYABLE_AMOUNT', 278)) : env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999);

    //     $order = $this->createOrder($order_amount);

    //     $this->promo_solo->update([
    //         'order_id' => $order->id,
    //     ]);

    //     if ($value == '-1') {
    //         LivewireAlert::title('Oops')
    //             ->text("Something went wrong")
    //             ->withOptions([
    //                 'html' => 'Please try again or Contact Support for assistance.',
    //             ])
    //             ->withConfirmButton()
    //             ->confirmButtonText('Close')
    //             ->timer(10000)
    //             ->error()
    //             ->show();

    //         PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_CUSTOMER_HAVE_NO_MARIICAS);

    //         return;
    //     }

    //     return redirect()->route('lp.solo1');
    // }

    public function uploadMariiCas()
    {
        // dd($this->promo_solo);
        $this->dispatch('show-loading');

        // $promo_solo = PromoSolo::find($this->promo_solo->id);
        // if ($promo_solo->has_upload_marii_cas == 1) {
        //     LivewireAlert::title('Error!')
        //         ->text('You have already uploaded MariiCas QR Code')
        //         ->error()
        //         ->show();

        //     return redirect()->route('lp.solo1');
        // }

        $validator = Validator::make(
            ['marii_cas_qr' => $this->marii_cas_qr],
            ['marii_cas_qr' => 'required|max:5120|mimes:pdf'],
            [
                'marii_cas_qr.max' => 'The MariiCas QR file must not be greater than 5 MB',
            ]
        );

        if ($validator->fails()) {
            LivewireAlert::title('Error')
                ->text($validator->errors()->first())
                ->position('center')
                ->error()
                ->show();

            $this->dispatch('hide-loading');

            return;
        }

        $marii_cas_qr = $this->marii_cas_qr->store('kyc/marii-cas-qr', 'local');

        // Convert the PDF to a temporary image on the private disk.
        $tempImage = storage_path('app/private/kyc/marii-cas-qr/'.uniqid('qr-', true).'.png');
        $pdf = new \Spatie\PdfToImage\Pdf(Storage::disk('local')->path($marii_cas_qr));
        $image = $pdf->selectPage(1)->save($tempImage)[0];

        // Read QR from the image, then remove the temporary image.
        try {
            $url = (string) (new QRCodeQRCode)->readFromFile($image);
            @unlink($tempImage);

            if (str_contains($url, 'https://insentif.marii.my')) {
                $this->dispatch('show-loading');

                Roach::startSpider(MariiCasSpider::class, new Overrides(startUrls: [$url]));

                $items = Roach::collectSpider(MariiCasSpider::class, new Overrides(startUrls: [$url]))[0]->all();

                $mariicas_url = $url;
                $mariicas_name = $items['customer'][0];
                $mariicas_expiry_date = $items['customer'][1];
                $mariicas_status = $items['customer'][2];
                $mariicas_code = $items['code'];

                if (! $mariicas_name && ! $mariicas_expiry_date && $mariicas_status && $mariicas_code) {

                    LivewireAlert::title('Error!')
                        ->text('Failed checking MariiCas QR Code')
                        ->error()
                        ->show();

                    $this->dispatch('hide-loading');

                    return;
                }

                if (Carbon::parse($mariicas_expiry_date)->addDay()->isPast()) {
                    LivewireAlert::title('Error!')
                        ->text('MariiCas QR Code has expired')
                        ->error()
                        ->show();

                    $this->dispatch('hide-loading');

                    return;
                }

                $user_extension = UserExtension::updateOrCreate([
                    'user_id' => Auth::user()->id,
                ], [
                    'mariicas_qr_url' => $mariicas_url,
                    'mariicas_qr_name' => $mariicas_name,
                    'mariicas_qr_expiry_date' => Carbon::parse($mariicas_expiry_date)->format('Y-m-d'),
                    'mariicas_qr_status' => $mariicas_status,
                    'mariicas_qr_code' => $mariicas_code,
                    'marii_cas_qr_file' => $marii_cas_qr,
                ]);

                if ($user_extension) {
                    $this->dispatch('hide-loading');

                    LivewireAlert::title('Success!')
                        ->text('MariiCas QR Code scanned successfully')
                        ->success()
                        ->show();

                    $order_amount = $this->product?->price ?? env('PROMO_PAYABLE_AMOUNT', 278);

                    $order = $this->createOrder($order_amount);

                    PromoSolo::where('id', $this->promo_solo->id)->update([
                        'order_id' => $order->id,
                        'has_marii_cas_rebate' => 1,
                        'has_upload_marii_cas' => 1,
                        'marii_cas_approved' => 0,
                        'total_payable' => $order_amount,
                    ]);

                    $access_token_model = new ModelsAccessToken;
                    $user_access_token = $access_token_model->createUserLoginAccessToken($this->promo_solo->customer_id);

                    PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_UPLOAD_MARIICAS);
                }
            } else {

                LivewireAlert::title('Error!')
                    ->text('Invalid MariiCas QR Code')
                    ->error()
                    ->show();

                // return redirect()->route('lp.solo1');
                return false;
            }
        } catch (\Exception $e) {
            LivewireAlert::title('Error')
                ->text('QR Code missing or unreadable in the uploaded file')
                ->position('center')
                ->error()
                ->show();

            $this->dispatch('hide-loading');
            Log::error($e->getMessage());

            return;
        }

        return redirect()->route('lp.solo1');
    }

    public function createSoloOrder()
    {
        $this->validate([
            'nric' => ['required', Rule::unique('user_extensions', 'nric')->ignore(Auth::user()->id, 'user_id'), new Nric],
            'channel_source' => 'required',
        ]);

        $user_extension = UserExtension::updateOrCreate([
            'user_id' => Auth::user()->id,
        ], [
            'nric' => $this->nric,
        ]);

        $promo = PromoSolo::updateOrCreate([
            'customer_id' => Auth::user()->id,
        ], [
            'channel_source' => $this->channel_source,
            'customer_name' => Auth::user()->name,
            'customer_phone_no' => Auth::user()->phone_no,
        ]);

        $this->promo_solo = $promo;

        LivewireAlert::title('Success!')
            ->position('center')
            ->success()
            ->show();

        return redirect()->route('lp.solo1');
    }

    public function agreeTerms()
    {
        $this->validate([
            'agree_terms' => 'required',
        ]);

        // $order = $this->createOrder(env('PROMO_PAYABLE_AMOUNT', 278));

        $order = Order::find($this->promo_solo->order_id);

        if (! $order) {
            $order = $this->createOrder(env('PROMO_PAYABLE_AMOUNT', 278));
        }

        $promo_solo = PromoSolo::updateOrCreate([
            'customer_id' => Auth::user()->id,
        ], [
            'order_id' => $order->id,
            'customer_agreement' => 1,
            'customer_name' => Auth::user()?->name,
            'customer_phone_no' => Auth::user()?->phone_no,
            'total_payable' => $this->product?->price ?? env('PROMO_PAYABLE_AMOUNT', 278),
        ]);

        $this->promo_solo = $promo_solo;

        $tax_rate = env('TAX_RATE', 0);
        $base_amount = $this->product?->price ?? env('PROMO_PAYABLE_AMOUNT', 278);
        $total_tax = round($base_amount * ($tax_rate / 100), 2);
        $total_wo_tax = round($base_amount - $total_tax, 2);

        $order->update([
            'total_wo_tax' => $total_wo_tax,
            'total_tax' => $total_tax,
            'total_w_tax' => $this->product?->price ?? env('PROMO_PAYABLE_AMOUNT', 278),
        ]);

        LivewireAlert::title('Success!')
            ->position('center')
            ->success()
            ->show();

        return redirect()->route('lp.solo1');
    }

    public function agreeCounterOffer()
    {
        $this->validate([
            'agree_counter_offer' => 'required',
        ]);

        // $order = $this->createOrder(env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999));

        $order = Order::find($this->promo_solo->order_id);

        if (! $order) {
            $order = $this->createOrder(env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999));
        }

        $promo_solo = PromoSolo::updateOrCreate([
            'customer_id' => Auth::user()->id,
        ], [
            'order_id' => $order->id,
            'accept_counter_offer' => 1,
            'total_payable' => env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999),
        ]);

        $this->promo_solo = $promo_solo;

        $tax_rate = env('TAX_RATE', 0);
        $total_tax = round(env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999) * ($tax_rate / 100), 2);
        $total_wo_tax = round(env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999) - $total_tax, 2);

        $order->update([
            'total_wo_tax' => $total_wo_tax,
            'total_tax' => $total_tax,
            'total_w_tax' => env('PROMO_PAYABLE_COUNTER_OFFER_AMOUNT', 2999),
        ]);

        LivewireAlert::title('Success!')
            ->position('center')
            ->success()
            ->show();

        return redirect()->route('lp.solo1');
    }

    public function selectPaymentMode($code)
    {
        Log::info('===Customer selected payment mode: '.$code);

        $this->dispatch('show-loading');

        $payment_request_url = $this->createPaymentRequest($this->payable_amount, [$code]);

        if ($payment_request_url) {
            return redirect($payment_request_url);
        }
    }

    public function uploadDetails()
    {
        $this->validate([
            'vehicle_colour' => 'required',
            'front_nric' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'back_nric' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'selfie_capture' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'delivery_address' => 'required',
            'delivery_state' => 'required',
            'delivery_postcode' => 'required',
        ], [
            'front_nric.max:5120' => 'Front NRIC size should be less than 5MB',
            'back_nric.max:5120' => 'Back NRIC size should be less than 5MB',
            'selfie_capture.max:5120' => 'Selfie Capture size should be less than 5MB',
        ]);

        $front_nric = $this->front_nric->store('kyc/front-nric-images', 'local');
        $back_nric = $this->back_nric->store('kyc/back-nric-images', 'local');
        $selfie_capture = $this->selfie_capture->store('kyc/selfie-capture-images', 'local');

        $user_extension = UserExtension::updateOrCreate([
            'user_id' => Auth::user()->id,
        ], [
            'front_nric_image' => $front_nric,
            'back_nric_image' => $back_nric,
            'selfie_capture' => $selfie_capture,
            // 'delivery_address' => $this->delivery_address
        ]);

        $this->promo_solo->update([
            'colour_ids' => $this->vehicle_colour,
            'delivery_address' => $this->delivery_address,
            'delivery_state' => $this->delivery_state,
            'delivery_postcode' => $this->delivery_postcode,
            'status' => 1,
        ]);

        $order = Order::find($this->promo_solo->order_id);
        $order->update([
            'status' => 1,
        ]);

        $order_extension = OrderExtension::updateOrCreate([
            'order_id' => $this->promo_solo->order_id,
        ], [
            'delivery_address' => $this->delivery_address,
            'delivery_state' => $this->delivery_state,
            'delivery_postcode' => $this->delivery_postcode,
        ]);

        $order_bike_details = OrderBikeDetails::where('order_id', $this->promo_solo->order_id)->first();

        if ($order_bike_details) {
            $order_bike_details->update([
                'colour' => $this->vehicle_colour,
            ]);
        }

        LivewireAlert::title('Success!')
            ->position('center')
            ->success()
            ->show();

        PromoSoloBroadcastMessageJob::dispatch($this->promo_solo->order, PromoSolo::NOTI_PRE_BOOKING_ORDER_COMPLETED);
    }

    public function createPaymentRequest($amount, $payment_mode = null)
    {
        $payment_request_url = null;
        $payment_reference = env('BPG_PREFIX', 0001).'-'.now()->format('YmdHisuv').make_number(5);

        $payment_request = PaymentRequest::create([
            'customer_id' => Auth::user()->id,
            'order_id' => $this->promo_solo->order_id,
            'type' => 'PAYMENT',
            'payment_reference' => $payment_reference,
            'amount' => $amount,
        ]);

        try {
            $bpg = new Bpg;
            $result = $bpg->requestPayment($amount, $payment_mode, $payment_request->id, $payment_reference, route('payment_callback.promo_callback', $payment_request->id), route('lp.solo1'));

            Log::info($result);
        } catch (\Throwable $th) {
            Log::error($th);

            LivewireAlert::title('Error!')
                ->text('Issue creating payment request')
                ->error()
                ->show();
        }

        if (isset($result['url'])) {
            $payment_request_url = $result['url'];
        }

        return $payment_request_url;
    }

    public function createOrder($amount)
    {
        $tax_rate = env('TAX_RATE', 0);
        $total_tax = round($amount * ($tax_rate / 100), 2);
        $total_wo_tax = round($amount - $total_tax, 2);

        $order = Order::create([
            'customer_id' => $this->promo_solo->customer_id,
            'customer_name' => $this->promo_solo->customer->name,
            'customer_phone_no' => $this->promo_solo->customer->phone_no,
            'customer_nric' => $this->promo_solo->customer->extension->nric,
            'order_number' => generateOrderNumber(),
            'has_marii_cas_rebate' => $this->promo_solo->has_marii_cas_rebate,
            'marii_cas_rebate_amount' => $this->promo_solo->marii_cas_approved ? $amount : 0,
            'tax_rate' => $tax_rate,
            'total_tax' => $total_tax,
            'total_wo_tax' => $total_wo_tax,
            'total_w_tax' => $amount,
            'status' => 0,
        ]);

        if ($order) {
            $order_extension = OrderExtension::updateOrCreate([
                'order_id' => $order->id,
            ], [
                'mariicas_qr_url' => $this->promo_solo->customer->extension?->mariicas_qr_url,
                'mariicas_qr_code' => $this->promo_solo->customer->extension?->mariicas_qr_code,
                'mariicas_qr_name' => $this->promo_solo->customer->extension?->mariicas_qr_name,
                'mariicas_qr_status' => $this->promo_solo->customer->extension?->mariicas_qr_status,
                'mariicas_qr_expiry_date' => $this->promo_solo->customer->extension?->mariicas_qr_expiry_date,
                'marii_cas_qr_file' => $this->promo_solo->customer->extension?->marii_cas_qr_file,
            ]);
        }

        // $product = Product::where('name', 'Promo Solo Bike')->first();

        if ($this->product) {
            $order_bike_details = OrderBikeDetails::create([
                'order_id' => $order->id,
                'code' => $this->product->code ?? '',
                'name' => $this->product->name ?? '',
                'colour' => $this->product->colour ?? '',
                'price' => $this->product->price ?? '',
                'total_wo_tax' => $total_wo_tax,
                'total_tax' => $total_tax,
                'total_w_tax' => $amount,
                'tax_rate' => $tax_rate,
            ]);
        }

        return $order;
    }

    public function scanQrCode($url)
    {
        // if ($this->promo_solo->has_upload_marii_cas == 1) {
        //     LivewireAlert::title('Error!')
        //         ->text('You have already uploaded MariiCas QR Code')
        //         ->error()
        //         ->show();

        //     return redirect()->route('lp.solo1');
        // }

        if (str_contains($url, 'https://insentif.marii.my')) {
            $this->dispatch('show-loading');

            Roach::startSpider(MariiCasSpider::class, new Overrides(startUrls: [$url]));

            $items = Roach::collectSpider(MariiCasSpider::class, new Overrides(startUrls: [$url]))[0]->all();

            $mariicas_url = $url;
            $mariicas_name = $items['customer'][0];
            $mariicas_expiry_date = $items['customer'][1];
            $mariicas_status = $items['customer'][2];
            $mariicas_code = $items['code'];

            if (! $mariicas_name && ! $mariicas_expiry_date && $mariicas_status && $mariicas_code) {

                LivewireAlert::title('Error!')
                    ->text('Failed checking MariiCas QR Code')
                    ->error()
                    ->show();

                return;
            }

            if (Carbon::parse($mariicas_expiry_date)->isPast()) {
                LivewireAlert::title('Error!')
                    ->text('MariiCas QR Code has expired')
                    ->error()
                    ->show();

                return;
            }

            $user_extension = UserExtension::updateOrCreate([
                'user_id' => Auth::user()->id,
            ], [
                'mariicas_qr_url' => $mariicas_url,
                'mariicas_qr_name' => $mariicas_name,
                'mariicas_qr_expiry_date' => Carbon::parse($mariicas_expiry_date)->format('Y-m-d'),
                'mariicas_qr_status' => $mariicas_status,
                'mariicas_qr_code' => $mariicas_code,
            ]);

            if ($user_extension) {
                $this->dispatch('hide-loading');

                LivewireAlert::title('Success!')
                    ->text('MariiCas QR Code scanned successfully')
                    ->success()
                    ->show();

                $order_amount = $this->product?->price ?? env('PROMO_PAYABLE_AMOUNT', 278);

                $order = $this->createOrder($order_amount);

                PromoSolo::where('id', $this->promo_solo->id)->update([
                    'order_id' => $order->id,
                    'has_marii_cas_rebate' => 1,
                    'has_upload_marii_cas' => 1,
                    'marii_cas_approved' => 0,
                    'total_payable' => $order_amount,
                ]);

                $access_token_model = new ModelsAccessToken;
                $user_access_token = $access_token_model->createUserLoginAccessToken($this->promo_solo->customer_id);

                PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_UPLOAD_MARIICAS);

                return true;
            }

            // return redirect()->route('lp.solo1')
            //     ->with('message', 'Scanned successfully.');
        } else {

            LivewireAlert::title('Error!')
                ->text('Invalid MariiCas QR Code')
                ->error()
                ->show();

            // return redirect()->route('lp.solo1');
            return false;
        }
    }

    public function checkAccessToken()
    {
        $check_token = ModelsAccessToken::where('token', $this->token)->where('data->type', 'user_login')->first();

        if (! $check_token) {
            Auth::logout();

            return redirect()->route('showLoginForm')
                ->with('message', 'Your token is invalid, please re-login.');
        }

        Auth::logout();

        if ($check_token->expired_at && $check_token->expired_at < now()) {
            return redirect()->route('showLoginForm')
                ->with('message', 'Your token has expired, please re-login.');
        }

        $token_data = json_decode($check_token->data);
        $data = $token_data->data;

        $user = User::find($data->user->id);

        Auth::login($user);

        return redirect()->route('lp.solo1')
            ->with('message', 'Signed in successfully.');
    }
}
