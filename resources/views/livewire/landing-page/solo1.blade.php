<div class="relative min-h-screen w-full bg-cover bg-center bg-no-repeat"
    style=" background-image: url('{{ asset('img/bg-lp-solo.png') }}');">
    @include('livewire.landing-page.solo1.navbar')
    <div
        class="{{ $promo_solo ? 'md:justify-center' : 'md:justify-between' }} relative flex min-h-screen flex-col pb-12 md:flex-row md:px-16">
        @if (!$promo_solo)
            <div class="md:max-w-1/2 flex flex-col px-6 py-10 md:py-24">
                <div class="relative flex h-full flex-col gap-y-4">
                    <div class="absolute left-0 top-0 h-full w-full">
                        <img src="{{ asset('img/solo_background.png') }}" alt="Solo Background"
                            class="-z-10 h-full w-full object-contain opacity-20">
                    </div>
                    <div class="relative">
                        <h2 class="mb-4 text-base text-white sm:mb-6 sm:text-lg">Hi! Welcome —</h2>
                        <h1
                            class="whitespace-nowrap text-xl font-semibold text-white md:whitespace-normal md:text-3xl lg:text-4xl">
                            SOLOERA
                            <span class="text-primary-berp">SOLO 1C</span> -
                            <br>
                            CUSTOMER ORDER FORM
                        </h1>
                    </div>
                    <div
                        class="md:max-w-3/4 relative mx-auto rounded-xl border border-gray-300 p-2 text-center text-white md:mx-0">
                        <h1 class="mb-4 text-sm font-bold sm:text-base">DISCLAIMER</h1>
                        <p class="text-xs leading-loose sm:text-sm">By signing up, you agree that Blueshark Malaysia
                            may collect
                            and
                            share your personal data (e.g. name, contact, ID) with Blueshark Malaysia and its marketing
                            partners for campaign-related marketing, verification, and
                            communication. Your data may be shared across platforms as
                            required. <br /> Contact <span class="font-semibold">support@bluesharkasean.com</span> to
                            access or
                            withdraw your data.</p>
                    </div>
                </div>
                @guest
                    <div class="mt-auto hidden md:block">
                        <h3 class="mb-2 mt-6 text-xs font-light text-neutral-600">Login if you have an account, or fill out
                            order form to place your order.</h3>
                        <a href="{{ route('login') }}"
                            class="bg-primary-berp border-primary-berp inline-block w-full cursor-pointer rounded-full border-2 px-4 py-1.5 text-center text-xs font-semibold text-white sm:w-fit">Login</a>
                    </div>
                @endguest
            </div>
        @endif
        <div class="my-4 flex w-full flex-col items-center justify-center p-4 sm:flex-row md:mb-4 md:mt-12">
            <div
                class="xl:max-w-4/5 mx-4 mb-6 flex min-h-80 w-full flex-col justify-between rounded-xl bg-[#141414] p-3 sm:p-6">
                @auth
                    <div class="flex flex-col">
                        @if ($promo_solo)
                            @if ($promo_solo->status == 0)
                                @if ($promo_solo->customer_agreement == 0 && $promo_solo->accept_counter_offer == 0)
                                    {{-- <p class="text-xl leading-loose text-center text-white md:text-2xl"><span
                                            class="text-2xl font-bold md:text-3xl">SOLOERA
                                            <span class="text-primary-berp">SOLO 1C</span></span></p> --}}
                                    <div class="flex justify-center p-4">
                                        <img src="{{ asset('img/soloera.png') }}" alt="Soloera" class="h-16 sm:h-20">
                                    </div>
                                    <div class="mt-8 rounded-xl bg-[#171818] p-3 sm:p-6">
                                        @if ($promo_solo->marii_cas_approved == 0 && $promo_solo->send_counter_offer == 0)

                                            @if ($promo_solo?->has_marii_cas_rebate == 0)
                                                {{-- <p class="text-sm text-center text-white md:text-base">Do you have a
                                                    MARiiCas QR Code?<span class="text-red-600">*</span></p>
                                                <div
                                                    class="grid grid-cols-2 gap-x-6 mx-auto my-6 w-3/4 text-sm md:text-base">
                                                    <button wire:click="hasMariiCas(1)"
                                                        class="px-3 py-2 font-semibold text-white rounded-full transition-all cursor-pointer bg-primary-berp">
                                                        Yes
                                                    </button>
                                                    <button wire:click="hasMariiCas(-1)"
                                                        class="px-3 py-2 font-semibold rounded-full transition-all cursor-pointer bg-primary-berp/40 text-primary-berp">
                                                        No
                                                    </button>
                                                </div> --}}
                                                @include('livewire.landing-page.solo1.scan-mariicas-qr')
                                            @elseif ($promo_solo?->has_marii_cas_rebate == 1)
                                                @if ($has_upload_marii_cas_qr)
                                                    <div
                                                        class="rounded-md bg-green-600 px-4 py-3 text-center text-sm text-white md:text-base md:font-semibold">
                                                        Successful!
                                                    </div>
                                                    <p class="mt-4 text-center text-sm text-white">You have submitted your
                                                        MARiiCas QR Code<br><br>We will verify and update you once the QR
                                                        Code is processed <br><br>If you require assistance, please contact
                                                        Blueshark Customer Care <a target="_blank"
                                                            href="https://wa.me/60122758862"
                                                            class="text-primary-berp hover:underline">012-2758862</a>.</p>
                                    </div>
                                @else
                                    {{-- <form id="upload-marii-cas" method="post"
                                        class="flex flex-col gap-y-6 text-sm md:text-base" wire:submit="uploadMariiCas">
                                        <label for="marii_cas_qr" class="">
                                            <p class="text-sm text-center text-white md:text-base">MariiCas
                                                QR (PDF)<span class="text-red-600">*</span></p>
                                            <div
                                                class="mx-auto mt-4 flex aspect-square cursor-pointer flex-col items-center justify-center gap-1 rounded-xl bg-[#1C1C1D] p-3 sm:w-1/3">
                                                <img src="{{ asset('img/upload_pdf.png') }}" alt="Upload PDF"
                                                    class="w-12 h-12">
                                                <p class="text-xs text-center text-white">Upload File</p>
                                            </div>
                                            <input type="file" name="marii_cas_qr" id="marii_cas_qr"
                                                wire:model.live='marii_cas_qr' required accept="application/pdf"
                                                onchange="previewPdf()"
                                                class="mt-2 hidden w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 font-light text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        </label>
                                        @error('marii_cas_qr')
                                            <span class="block text-red-600">{{ $message }}</span>
                                        @enderror

                                        @if ($marii_cas_qr)
                                            <button type="submit"
                                                class="px-4 py-3 mt-2 w-full font-semibold text-white rounded-md cursor-pointer bg-primary-berp">Submit</button>
                                        @endif
                                        <div class="mt-4 w-full">
                                            <iframe wire:ignore.self id="marii_cas_qr_preview" style="display: none"
                                                width="100%" height="500"></iframe>
                                        </div>
                                    </form> --}}

                                    @include('livewire.landing-page.solo1.scan-mariicas-qr')
                                    {{-- </div> --}}
                                @endif
                            @elseif ($promo_solo?->has_marii_cas_rebate == -1)
                                <div
                                    class="bg-primary-berp rounded-md px-3 py-2.5 text-center text-sm font-semibold text-white sm:text-base">
                                    We can't register you at this time <br />Let us help you.</div>
                                <p class="mt-4 text-center text-xs text-white sm:text-sm"><span>No MARiiCas QR yet? No
                                        worries! <br>
                                        Click
                                        the below
                                        link to
                                        register and we'll get in touch with you shortly.</span> <br>
                                    <a href="https://insentif.marii.my/user/register" target="_blank"
                                        class="text-primary-berp my-4 inline-block hover:underline">https://insentif.marii.my/user/register</a>
                                    <br>
                                    <span class="font-bold text-white">Customer Care : <a target="_blank"
                                            href="https://wa.me/60122758862"
                                            class="text-primary-berp hover:underline">012-2758862</a></span>
                                </p>
                            @endif
                        @else
                            @if ($promo_solo->marii_cas_approved == 1)
                                <div
                                    class="absolute inset-0 flex min-h-screen items-center justify-center bg-[#0B0506]/60 p-2">
                                    <div class="w-full rounded-xl bg-gray-100 p-4 shadow-xl sm:w-1/2 sm:p-8">
                                        <h1 class="mb-6 text-center font-bold sm:text-xl">SOLO1 C Pre-Launch Promotion Terms
                                            &
                                            Condition.
                                        </h1>
                                        <a href="{{ asset('SoloEra Solo 1C Pre-Launch Promotion - Terms and Conditions.pdf') }}"
                                            target="_blank"
                                            class="bg-primary-berp mb-2 inline-block rounded p-1 text-xs text-white">Fullscreen</a>
                                        <div class="max-h-[400px] overflow-y-scroll rounded-xl bg-white">
                                            <iframe
                                                src="{{ asset('SoloEra Solo 1C Pre-Launch Promotion - Terms and Conditions.pdf') }}"
                                                wire:ignore.self id="solo1_agreement" width="100%"
                                                height="400"></iframe>
                                        </div>
                                        <form action="" class="mt-6" wire:submit='agreeTerms'>
                                            <label for="agree_terms" class="flex gap-2">
                                                <input type="checkbox" name="agree_terms" id="agree_terms"
                                                    wire:model='agree_terms' required
                                                    class="checked:bg-primary-berp accent-primary-berp">
                                                <span class="text-sm">I have read and agree to the
                                                    terms and conditions of this
                                                    agreement.</span>
                                            </label>
                                            <button type="submit"
                                                class="bg-primary-berp mt-2 w-full cursor-pointer rounded-md px-4 py-3 font-semibold text-white">Agree</button>
                                        </form>
                                    </div>
                                </div>
                    </div>
                @elseif ($promo_solo->send_counter_offer == 1)
                    <div class="absolute inset-0 flex min-h-screen items-center justify-center bg-[#0B0506]/60 p-2">
                        <div class="w-full rounded-xl bg-gray-100 p-4 shadow-xl sm:w-1/2 sm:p-8">
                            <h1 class="mb-6 text-center font-bold sm:text-xl">SOLO1 C Pre-Launch Promotion Terms &
                                Condition.
                            </h1>
                            <a href="{{ asset('SoloEra Solo 1C Pre-Launch Promotion - Terms and Conditions.pdf') }}"
                                target="_blank"
                                class="bg-primary-berp mb-2 inline-block rounded p-1 text-xs text-white">Fullscreen</a>
                            <div class="max-h-[400px] overflow-y-scroll rounded-xl bg-white">
                                <iframe src="{{ asset('SoloEra Solo 1C Pre-Launch Promotion - Terms and Conditions.pdf') }}"
                                    wire:ignore.self id="solo1_agreement" width="100%" height="400"></iframe>
                            </div>
                            <form action="" class="mt-6" wire:submit='agreeCounterOffer'>
                                <label for="agree_counter_offer" class="flex gap-2">
                                    <input type="checkbox" name="agree_counter_offer" id="agree_counter_offer"
                                        wire:model='agree_counter_offer' required
                                        class="checked:bg-primary-berp accent-primary-berp">
                                    <span class="text-sm">I have read and agree to the
                                        terms and conditions of this
                                        agreement.</span>
                                </label>
                                <button type="submit"
                                    class="bg-primary-berp mt-2 w-full cursor-pointer rounded-md px-4 py-3 font-semibold text-white">Agree</button>
                            </form>
                        </div>
                    </div>
                @elseif ($promo_solo->marii_cas_approved == -1)
                    {{-- <div class="px-4 py-2 text-sm font-semibold text-center text-white rounded-md bg-accent-berp">
                    Opps! Your MariiCas QR is rejected <br>Please contact our customer
                    service
                    for
                    support.
                </div> --}}
                    @include('livewire.landing-page.solo1.scan-mariicas-qr')
                    @endif
                    @endif
                @else
                    @if ($promo_solo->order?->paymentAmount() <= 0)
                        <h1 class="mb-6 text-xl font-bold text-white">Payment Details</h1>
                        <div
                            class="grid grid-cols-3 gap-4 rounded-full bg-[#0b0506] bg-gradient-to-r from-[#AF185B]/20 to-[#0870BF]/20 px-4 py-2 text-sm sm:px-8 sm:py-4">
                            <span class="font-semibold text-white">Pay To</span>
                            <span class="col-span-2 text-white">Blueshark Malaysia Sdn Bhd</span>
                        </div>
                        <div class="mt-4 grid grid-cols-1 gap-2 rounded-full px-4 text-sm sm:grid-cols-3 sm:gap-4 sm:px-8">
                            <p class="whitespace-nowrap font-semibold text-white">Terminal Name
                            </p>
                            <p class="col-span-2 text-white">SOLO 1</p>
                            <p class="mt-2 whitespace-nowrap align-middle font-semibold text-white">
                                Amount
                                (RM) </p>
                            <div class="col-span-2 w-full rounded-md bg-[#1C1C1D] px-3 py-2 text-white sm:w-1/3">
                                <p class="text-white">{{ number_format($payable_amount, 2) }}</p>
                            </div>
                            <p class="mt-2 whitespace-nowrap font-semibold text-white">URL </p>
                            <a href="{{ $payment_request_url }}"
                                class="text-primary-berp col-span-2 self-center truncate">{{ $payment_request_url }}</a>
                            @if ($payment_request_url)
                                <div class="hidden sm:block"></div>
                                <button
                                    class="bg-primary-berp col-span-2 w-fit cursor-pointer rounded-full px-2 py-1 text-xs text-white"
                                    onclick="navigator.clipboard.writeText('{{ $payment_request_url }}'); alert('Copied to clipboard')">Copy</button>
                            @endif
                            @if ($payment_qr_code)
                                <p class="mt-2 font-semibold text-white">QR Code</p>
                                <div class="col-span-2 h-40 w-40 rounded-md bg-white p-3">
                                    <img style="width: 100%;mix-blend-mode: multiply"
                                        src="data:image/jpeg;base64,{{ $payment_qr_code }}" alt="">
                                </div>
                            @endif
                            <div
                                class="col-span-full mx-auto rounded-xl border border-gray-300 p-2 text-center text-gray-300 md:mx-0 lg:mx-auto lg:w-3/4">
                                <h1 class="mb-4 text-sm font-bold sm:text-base">DISCLAIMER</h1>
                                <p class="text-xs leading-loose sm:text-sm">This <span class="font-bold">RM 278</span>
                                    is only a security deposit,
                                    there will be a
                                    balance settlement to pay upon vehicle collection
                                    Please click the link below to view the full pricing list:</p>
                                <a href="{{ asset('SoloEra Solo 1C Pre-Launch Promotion - Terms and Conditions.pdf') }}"
                                    target="_blank"
                                    class="bg-primary-berp mx-auto mt-4 flex w-fit items-center justify-center gap-x-2 rounded-lg px-3 py-2 text-center font-semibold text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        class="size-6">
                                        <path fill-rule="evenodd"
                                            d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625ZM7.5 15a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 7.5 15Zm.75 2.25a.75.75 0 0 0 0 1.5H12a.75.75 0 0 0 0-1.5H8.25Z"
                                            clip-rule="evenodd" />
                                        <path
                                            d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z" />
                                    </svg>
                                    <span class="text-sm">Full Price and Terms and Conditions</span>
                                </a>
                            </div>

                        </div>
                        {{-- @if ($payment_request_url)
                                                <a href="{{ $payment_request_url }}"
                                                    class="inline-block px-3 py-2 mt-4 w-full text-sm font-semibold text-center text-white rounded-md cursor-pointer bg-primary-berp sm:mt-8">Click
                                                    to Pay</a>
                                            @endif --}}
                    @else
                        <div class="flex justify-center p-4">
                            <img src="{{ asset('img/soloera.png') }}" alt="Soloera" class="h-16 sm:h-20">
                        </div>
                        <div class="rounded-md bg-green-600 px-4 py-2 text-center text-sm font-semibold text-white">
                            Payment Success</div>
                        <p class="mb-8 mt-4 text-sm text-white">Please complete your details</p>
                        <form method="post" class="flex flex-col gap-y-6" wire:submit='uploadDetails'>
                            <label for="vehicle_colour" class="">
                                <span class="text-white">Select Vehicle Colour <span class="text-red-600">*</span></span>
                                <select name="vehicle_colour" id="vehicle_colour" required
                                    wire:model.live='vehicle_colour'
                                    class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-sm text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="" disabled selected class="text-gray-400">
                                        Select
                                        Vehicle
                                        Colour
                                    </option>
                                    @foreach ($vehicle_colours as $id => $vehicle_colour)
                                        <option value="{{ $id }}">{{ $vehicle_colour }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_colour')
                                    <span class="block text-red-600">{{ $message }}</span>
                                @enderror
                            </label>
                            <div class="-mt-4">
                                <button type="button" id="toggle-vehicle-illustration"
                                    class="text-primary-berp cursor-pointer text-xs font-medium hover:underline">Show
                                    Illustration</button>
                                <div id="vehicle-illustration"
                                    class="mt-4 grid hidden w-full grid-cols-1 gap-4 sm:grid-cols-3">
                                    @foreach ($product_images as $key => $image)
                                        <div class="">
                                            <div class="flex w-full items-center justify-center rounded-md bg-white p-4">
                                                <img src="{{ asset('img/products/' . $image) }}"
                                                    alt="{{ $key }}" class="w-1/2">
                                            </div>
                                            <p class="mt-1 text-center text-sm font-semibold text-white">
                                                {{ $key }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-3">
                                <label for="front_nric" class="">
                                    <span class="text-white">Front NRIC Image
                                        <span class="text-red-600">*</span>
                                    </span>
                                    <input type="file" name="front_nric" id="front_nric" required accept="image/*"
                                        onchange="showLoading()" autocomplete="front_nric" wire:model.live='front_nric'
                                        class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-sm text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="text-xs font-light text-white">Max Size: 5MB</span>
                                    @error('front_nric')
                                        <span class="block text-red-600">{{ $message }}</span>
                                    @enderror
                                </label>
                                <label for="back_nric" class="">
                                    <span class="text-white">Back NRIC Image
                                        <span class="text-red-600">*</span>
                                    </span>
                                    <input type="file" name="back_nric" id="back_nric" required accept="image/*"
                                        onchange="showLoading()" autocomplete="back_nric" wire:model.live='back_nric'
                                        class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-sm text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="text-xs font-light text-white">Max Size: 5MB</span>
                                    @error('back_nric')
                                        <span class="block text-red-600">{{ $message }}</span>
                                    @enderror
                                </label>
                                <label for="selfie_capture" class="">
                                    <span class="text-white">Selfie Image
                                        <span class="text-red-600">*</span>
                                    </span>
                                    <input type="file" name="selfie_capture" id="selfie_capture" required
                                        accept="image/*" onchange="showLoading()" autocomplete="selfie_capture"
                                        wire:model.live='selfie_capture'
                                        class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-sm text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="text-xs font-light text-white">Max Size: 5MB</span>
                                    @error('selfie_capture')
                                        <span class="block text-red-600">{{ $message }}</span>
                                    @enderror
                                </label>
                            </div>
                            <div class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-4">
                                <label for="delivery_address" class="sm:col-span-2">
                                    <span class="text-white">Address <span class="text-red-600">*</span></span>
                                    <input type="text" name="delivery_address" id="delivery_address" required
                                        wire:model.live='delivery_address'
                                        class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-sm text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    @error('delivery_address')
                                        <span class="block text-red-600">{{ $message }}</span>
                                    @enderror
                                </label>
                                <label for="delivery_state" class="">
                                    <span class="text-white">State <span class="text-red-600">*</span></span>
                                    <input type="text" name="delivery_state" id="delivery_state" required
                                        wire:model.live='delivery_state'
                                        class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-sm text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    @error('delivery_state')
                                        <span class="block text-red-600">{{ $message }}</span>
                                    @enderror
                                </label>
                                <label for="delivery_postcode" class="">
                                    <span class="text-white">Postcode <span class="text-red-600">*</span></span>
                                    <input type="text" name="delivery_postcode" id="delivery_postcode" required
                                        wire:model.live='delivery_postcode'
                                        class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-sm text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    @error('delivery_postcode')
                                        <span class="block text-red-600">{{ $message }}</span>
                                    @enderror
                                </label>
                            </div>
                            @if ($vehicle_colour && $front_nric && $back_nric && $selfie_capture && $delivery_address)
                                <button type="submit"
                                    class="bg-primary-berp mt-4 w-full cursor-pointer rounded-md px-4 py-3 font-semibold text-white sm:mt-8">Submit</button>
                            @endif
                        </form>
                    @endif
                    @endif
                @elseif ($promo_solo->status == 1)
                    <div class="rounded-md bg-green-600 px-4 py-2 text-center text-sm font-semibold text-white">
                        You booking order is successfully !</div>
                    <div class="my-4 flex flex-col items-center text-white">
                        <div class="grid grid-cols-2">
                            <span>Model :</span>
                            <span class="font-semibold">SOLO 1C</span>
                            <span>Colour :</span>
                            <span class="font-semibold">{{ ucwords($promo_solo->productColour() ?? '-') }}</span>
                        </div>
                    </div>
                    <p class="mt-8 text-center text-white">Please note that the <span class="font-semibold">RM278</span>
                        is a booking deposit only. The
                        remaining balance will be required upon vehicle collection.
                        Our authorized representative will contact you to proceed with the next steps.
                        <br>
                        <br>
                        Thankyou.
                    </p>
                    @endif
                </div>
            @else
                @include('livewire.landing-page.solo1.order-form')
            </div>
            @endif
            <div class="mt-12 flex justify-center"><button onclick="logout(this)"
                    class="text-accent-berp cursor-pointer text-sm font-semibold">Logout</button>
            </div>
        @else
            @include('livewire.landing-page.solo1.order-form')
        @endauth
    </div>
    @auth
        @if (
            $promo_solo &&
                $promo_solo->status == 0 &&
                ($promo_solo->customer_agreement == 1 || $promo_solo->accept_counter_offer == 1) &&
                $promo_solo->order?->paymentAmount() <= 0)
            <div class="flex flex-col">
                <span class="text-3xl font-bold text-white sm:whitespace-nowrap">Choose Payment Mode</span>
                <div class="mt-6 flex flex-col gap-6">
                    @foreach ($payment_modes as $payment_mode)
                        <div class="flex cursor-pointer items-center gap-x-4 rounded-xl bg-[#1C1C1D] p-3"
                            wire:click='selectPaymentMode("{{ $payment_mode['code'] }}")'>
                            <div class="flex h-16 w-20 items-center justify-center rounded-xl bg-white p-3">
                                <img src="{{ asset($payment_mode['image']) }}" alt="{{ $payment_mode['name'] }}"
                                    class="h-full w-full object-contain">
                            </div>
                            <div class="flex flex-col">
                                <span class="font-semibold text-white">{{ $payment_mode['name'] }}</span>
                                @if ($payment_mode['description'])
                                    <span class="text-sm text-white">
                                        ({{ $payment_mode['description'] }})
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        @endif
    @endauth
    @guest
        <div class="mt-auto block md:hidden">
            <h3 class="mb-2 mt-6 text-xs font-light text-neutral-600">Login if you have an account, or fill out
                order form to place your order.</h3>
            <a href="{{ route('login') }}"
                class="bg-primary-berp border-primary-berp inline-block w-full cursor-pointer rounded-full border-2 px-4 py-1.5 text-center text-xs font-semibold text-white sm:w-fit">Login</a>
        </div>
    @endguest
</div>

</div>
<div class="absolute bottom-4 right-4 flex shrink items-end justify-end px-2 py-2 sm:px-6 sm:py-8">
    <img src="{{ asset('img/ride_ahead.png') }}" alt="Ride Ahead" class="h-6 sm:h-10">
    {{-- <div class="flex flex-col gap-y-4">
    </div> --}}
</div>

</div>

{{-- @push('scripts') --}}
@script
    <script>
        @guest


        const input = document.querySelector('#phone_no');
        const iti = window.intlTelInput(input, {
            initialCountry: "auto",
            geoIpLookup: (success, failure) => {
                fetch("https://ipapi.co/json")
                    .then((res) => res.json())
                    .then((data) => success(data.country_code))
                    .catch(() => failure());
            },
            loadUtilsOnInit: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/utils.js",
            autoPlaceholder: "aggressive",
            formatAsYouType: false,
            separateDialCode: true,
            formatOnDisplay: false,
            strictMode: true,
            hiddenInput: (input) => ({
                phone: "phone_full",
                country: "country_code"

            }),
            onlyCountries: [],
            countryOrder: ['my', 'sg', 'id', 'th', 'vn', 'ph', 'kh', 'la', 'mm', 'bn'],
            useFullscreenPopup: false,
        });
        @endguest

        $wire.on('show-loading', () => {
            showLoading();
        });

        $wire.on('hide-loading', () => {
            hideLoading();
        });


        $(document).ready(function() {
            @if (
                $promo_solo &&
                    ($promo_solo->has_upload_marii_cas == 0 ||
                        ($promo_solo->has_upload_marii_cas == 1 && $promo_solo->marii_cas_approved == -1)) &&
                    $upload_marii_cas_method != 'pdf')
                startScanning();
            @endif

            let otpTimer = null;
            let attemptCount = 0; // Counter to track the number of OTP attempts


            // Initially hide CAPTCHA
            $('#captcha-container').hide();

            // Listen for country code changes
            $("#phone_no").on("countrychange", function() {
                const countryCode = iti.getSelectedCountryData().dialCode;

                // Show or hide CAPTCHA based on the selected country code
                if (countryCode === "60") {
                    if ($("#phone_no").val().charAt(0) == '0') {
                        $("#phone_no").val($("#phone_no").val().slice(1));
                    }
                    $('#captcha-container').hide(); // Hide CAPTCHA for Malaysia
                } else {
                    $('#captcha-container').show(); // Show CAPTCHA for other countries
                }
            });

            // $("#phone_no").blur(function() {
            //     const countryCode = iti.getSelectedCountryData().dialCode;
            //     if (countryCode === "60" && $("#phone_no").val().charAt(0) == '0') {
            //         $("#phone_no").val($("#phone_no").val().slice(1));
            //     }
            // })

            $('#register').submit(function(e) {
                e.preventDefault();

                $("#loading").removeAttr('wire:loading');

                // Check if phone number is valid
                const isValid = iti.isValidNumber();

                if (!isValid) {
                    $("#loading").attr('wire:loading', true);
                    Swal.fire("Whoops!",
                        "The phone number you entered is invalid. Please verify it before submitting.",
                        "warning");
                    return false;
                }

                // if (iti.getSelectedCountryData().dialCode == '60' && $("#phone_no").val().charAt(0) ==
                //     '0') {
                //     $("#loading").attr('wire:loading', true);
                //     Swal.fire("Whoops!",
                //         "The phone number you entered is invalid. Please verify it before submitting.",
                //         "warning");
                //     return false;
                // }

                //validate name and password
                if ($('#fullname').val() == '') {

                    $("#loading").attr('wire:loading', true);
                    Swal.fire("Whoops!", "Please enter your fullname.", "warning");
                    return false;
                }

                if ($('#password').val() == '') {
                    $("#loading").attr('wire:loading', true);
                    Swal.fire("Whoops!", "Please enter your password.", "warning");
                    return false;
                }

                if ($('#nric').val().length != 12) {
                    $("#loading").attr('wire:loading', true);
                    Swal.fire("Whoops!", "Please enter valid NRIC.", "warning");
                    return false;
                }


                $wire.checkNric($('#nric').val()).then(function(check_nric) {
                    console.log({
                        check_nric
                    });

                    if (check_nric) {
                        $("#loading").attr('wire:loading', true);
                        Swal.fire("Error!", "NRIC already registered", "error");

                        window.location.href = "{{ route('login') }}?phone_no=" + $(
                            '#phone_no').val() + "&register=false";
                    }

                });

                checkUserExists(iti.getNumber()).then(() => {
                    let captchaToken = '';
                    if ($('#captcha-container').is(":visible")) {
                        let captchaResponse = grecaptcha.getResponse();

                        if (!captchaResponse) {

                            $("#loading").attr('wire:loading', true);
                            Swal.fire("Error!", "Please complete the reCAPTCHA verification.",
                                "error");
                            return false;
                        }

                        verifyCaptchaToken(captchaResponse, function(isTokenValid) {
                            if (isTokenValid) {
                                showOtpMethod();
                            } else {

                                $("#loading").attr('wire:loading', true);
                                Swal.fire("Error!",
                                    "reCAPTCHA verification failed. Please try again.",
                                    "error");
                            }
                        });
                    } else {
                        showOtpMethod();
                    }
                });

            });


            function checkUserExists(phone_no) {
                return new Promise((resolve, reject) => {

                    // Prepare data object
                    const data = {
                        phone_no: phone_no,
                    };

                    console.log("Check User Exists");
                    console.log(data);

                    $.ajax({
                        url: "{{ config('ids-login.host') }}/api/login/check_user",
                        type: "GET",
                        headers: {
                            'Authorization': 'Bearer {{ $bearer_token }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        data: data,
                        success: function(response) {
                            window.location.href = "{{ route('login') }}?phone_no=" + $(
                                '#phone_no').val() + "&register=false";
                        },
                        error: function(xhr, status, error) {
                            console.log("Error: ", xhr.responseText);

                            try {
                                const response = JSON.parse(xhr.responseText);

                                // Check for specific "User not found" message and code
                                if (xhr.status === 403 && response.code === "403" && response
                                    .message === "User not found") {
                                    resolve(); // Proceed to OTP
                                } else {
                                    // Handle all other 403s or other messages
                                    Swal.fire("Error!", response.message ||
                                        "Something went wrong.", "error");
                                    reject(response);
                                }
                            } catch (e) {
                                // Fallback if response is not JSON
                                Swal.fire("Error!",
                                    "Unexpected server response. Please try again.", "error"
                                );
                                reject(xhr);
                            }
                        }
                    });
                });
            }

            function verifyCaptchaToken(token, callback) {

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                // Send the token to Google's reCAPTCHA API for verification
                fetch("{{ route('recaptcha.verify') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': csrfToken // Include CSRF token in headers
                        },
                        body: new URLSearchParams({
                            'g-recaptcha-response': token
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.message === 'Recaptcha verification success') {
                            callback(true); // Token is valid
                        } else {
                            callback(false); // Token is invalid
                        }
                    })
                    .catch(error => {
                        console.error("Error during reCAPTCHA verification:", error);
                        callback(false); // In case of error, consider it invalid
                    });
            }

            function showOtpMethod() {

                $("#loading").attr('wire:loading', true);
                // Determine if Call button should be shown
                const callButton =
                    attemptCount >= 2 ?
                    `
					<button id="call" class="btn btn-primary" data-method="call">
						<i class="fas fa-phone-alt"></i> Call
					</button>
				` :
                    '';

                Swal.fire({
                    title: 'One Time Password (OTP)',
                    html: `
						<p class="swal2-description">Your OTP will be sent to ` +
                        iti.getNumber() + `</p>
						<br />
						<p class="swal2-subtitle">Please Choose How To Receive It</p>
						<br />
						<div id="otp-btns" style="display: flex; gap: 10px; justify-content: center;">
							<button id="sms" data-method="sms" class="btn btn-primary">
								SMS
							</button>
							<button id="whatsapp" data-method="whatsapp" class="btn btn-primary" style="background-color: #25d366 !important;">
								Whatsapp
							</button>
							${callButton}
						</div>
					`,
                    showCancelButton: false,
                    showConfirmButton: false,
                    showCloseButton: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                });

                // Ensure handlers are not duplicated
                $(document).off('click', '#sms, #whatsapp, #call');
                $(document).on('click', '#sms, #whatsapp, #call', function() {

                    Swal.showLoading();
                    $('#otp-btns').hide();

                    attemptCount++; // Increment attempt count on each selection

                    const method = $(this).data('method');

                    const phone_no = iti.getNumber();

                    // Prepare data object
                    const data = {
                        phone_no: iti.getSelectedCountryData().dialCode == '60' && $("#phone_no").val()
                            .charAt(0) ==
                            '0' ? $("#phone_no").val().slice(1) : $("#phone_no").val(),
                        country_code: '+' + iti.getSelectedCountryData().dialCode,
                        display_name: $('#fullname').val(),
                        name: $('#fullname').val(),
                        password: $('#password').val(),
                        password_confirmation: $('#password').val(),
                    };

                    if (method === 'whatsapp') {
                        data.is_whatsapp = true;
                    } else if (method === 'call') {
                        data.is_phone = true;
                    }

                    // Call IDS using AJAX
                    $.ajax({
                        url: "{{ config('ids-login.host') }}/api/register/request_otp",
                        type: "POST",
                        headers: {
                            'Authorization': 'Bearer {{ $bearer_token }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        data: JSON.stringify(data),
                        success: function(response) {

                            Swal.hideLoading();
                            $('#otp-btns').show();

                            console.log(response);
                            showOtpInput(method);
                        },
                        error: function(xhr, status, error) {

                            Swal.hideLoading();
                            $('#otp-btns').show();

                            console.log(xhr.responseText);

                            Swal.fire('Error!', xhr.responseJSON.message, 'error');
                        },
                    });
                });
            }

            function showOtpInput(method) {
                if (otpTimer !== null) clearInterval(otpTimer); // Clear existing timer

                // Timer countdown
                const otpTimeout = 30 * 1000; // 30 seconds
                const endTime = Date.now() + otpTimeout;

                const data = {
                    phone_no: iti.getSelectedCountryData().dialCode == '60' && $("#phone_no").val().charAt(0) ==
                        '0' ? $("#phone_no").val().slice(1) : $("#phone_no").val(),
                    country_code: '+' + iti.getSelectedCountryData().dialCode,
                    name: $('#fullname').val(),
                    nric: $('#nric').val(),
                    email: $('#email').val(),
                    password: $('#password').val(),
                    password_confirmation: $('#password').val(),
                    channel_source: $('#channel_source').val(),
                };

                Swal.fire({
                    title: `Enter OTP sent via ${method}`,
                    input: 'text',
                    inputAttributes: {
                        autocapitalize: 'off',
                        placeholder: 'Enter OTP',
                    },
                    showCancelButton: false,
                    confirmButtonText: 'Verify',
                    showLoaderOnConfirm: true,
                    footer: '<button id="request-new-otp" class="btn btn-secondary" disabled>Request New OTP (1:00)</button>',
                    preConfirm: async (otp) => {
                        Swal.showLoading();

                        // return $wire.saveAndLoginUser(data);
                        // return false;
                        try {

                            const response = await fetch(
                                "{{ config('ids-login.host') }}/api/register/verify_otp", {
                                    method: "POST",
                                    headers: {
                                        'Authorization': 'Bearer {{ $bearer_token }}',
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        otp,
                                        phone_no: iti.getSelectedCountryData().dialCode ==
                                            '60' && $("#phone_no").val().charAt(0) ==
                                            '0' ? $("#phone_no").val().slice(1) : $(
                                                "#phone_no").val(),
                                        country_code: '+' + iti.getSelectedCountryData()
                                            .dialCode,
                                        display_name: document.getElementById('fullname')
                                            .value,
                                        name: document.getElementById('fullname').value,
                                        password: document.getElementById(
                                            'password').value,
                                        password_confirmation: document.getElementById(
                                            'password').value,
                                    })
                                });

                            console.log({
                                response
                            });

                            // return;

                            if (!response.ok) {
                                const errorData = await response.json();
                                Swal.showValidationMessage(errorData.message ||
                                    "OTP verification failed");
                                throw new Error(errorData.message);
                            }

                            return $wire.saveAndLoginUser(data);

                            return await response.json();
                        } catch (error) {
                            Swal.hideLoading();
                            Swal.fire({
                                icon: "error",
                                title: "UNSUCCESSFUL",
                                text: "Something went wrong. Please try again or contact Support for assistances",
                                showCancelButton: false,
                                showConfirmButton: true,
                                confirmButtonText: "Close",
                            });
                            throw error;
                        }
                    },
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire('Successful!', 'Your account has been successfully registered.',
                                'success')
                            .then(() => {
                                window.location.reload();
                            });
                    }
                });

                // Handle timer
                otpTimer = setInterval(() => {
                    const now = Date.now();
                    const distance = endTime - now;

                    if (distance <= 0) {
                        clearInterval(otpTimer);
                        $('#request-new-otp').prop('disabled', false).text('Request New OTP');
                    } else {
                        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                        $('#request-new-otp').text(`Request New OTP (${minutes}:${seconds})`);
                    }
                }, 1000);

                // Handle "Request New OTP" button
                $(document).off('click', '#request-new-otp');
                $(document).on('click', '#request-new-otp', function() {
                    if (!$(this).prop('disabled')) {
                        Swal.fire('New OTP Requested', 'A new OTP has been sent to your phone.', 'info');
                        showOtpMethod(); // Restart OTP method selection
                    }
                });
            }

            $("#toggle-vehicle-illustration").click(function() {
                $("#vehicle-illustration").toggleClass("hidden");

                if ($("#vehicle-illustration").hasClass("hidden")) {
                    $("#toggle-vehicle-illustration").text("Show Illustration");
                } else {
                    $("#toggle-vehicle-illustration").text("Hide Illustration");
                }

            });


            // var resultContainer = document.getElementById('qr-reader-results');
            const html5QrCode = new Html5Qrcode("qr-reader");
            var lastResult, countResults = 0;

            function startScanning() {
                Html5Qrcode.getCameras().then(devices => {
                    console.log({
                        devices
                    })
                    /**
                     * devices would be an array of objects of type:
                     * { id: "id", label: "label" }
                     */
                    if (devices && devices.length) {
                        var cameraId = devices[0].id;
                        // .. use this to start scanning.

                        html5QrCode.start({
                                    facingMode: "environment"
                                }, {
                                    fps: 10, // Optional, frame per seconds for qr code scanning
                                    qrbox: {
                                        width: 270,
                                        height: 270
                                    } // Optional, if you want bounded box UI
                                },
                                (decodedText, decodedResult) => {
                                    onScanSuccess(decodedText, decodedResult);
                                },
                                (errorMessage) => {
                                    // parse error, ignore it.
                                })
                            .catch((err) => {
                                // Start failed, handle it.
                            });

                    }
                }).catch(err => {
                    // handle err
                });
            }

            function onScanSuccess(decodedText, decodedResult) {
                if (decodedText !== lastResult) {
                    ++countResults;
                    lastResult = decodedText;
                    // Handle on success condition with the decoded message.
                    console.log(`Scan result ${decodedText}`, decodedResult);
                    $wire.scanQrCode(decodedText).then(function(result) {
                        console.log({
                            result
                        });

                        if (result) {
                            $("#loading").attr('wire:loading', true);
                            Swal.fire("Success!", "MariiCas QR Code scanned successfully", "success");

                            window.location.href = "{{ route('lp.solo1') }}";
                        } else {
                            $("#loading").attr('wire:loading', false);
                            Swal.fire("Error!", "Invalid MariiCas QR Code", "error");
                        }

                    });

                }
            }

            // var html5QrcodeScanner = new Html5QrcodeScanner(
            //     "qr-reader", {
            //         fps: 10,
            //         qrbox: 250
            //     });
            // html5QrcodeScanner.render(onScanSuccess);

            $("#qr-reader").click(function() {
                startScanning();
            })

            $("#qr-input-file").change(function(e) {
                if (e.target.files.length == 0) {
                    // No file selected, ignore 
                    return;
                }

                const imageFile = e.target.files[0];
                // Scan QR Code
                html5QrCode.scanFile(imageFile, true)
                    .then(decodedText => {
                        onScanSuccess(decodedText);
                    })
                    .catch(err => {
                        // failure, handle it.
                        console.log(`Error scanning file. Reason: ${err}`)
                    });
            });
        })
    </script>
@endscript
{{-- @endpush --}}
