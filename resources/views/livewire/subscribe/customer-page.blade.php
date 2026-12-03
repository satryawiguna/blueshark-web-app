<div id="content" class="content relative min-h-screen overflow-hidden">
    @include('livewire.subscribe.step', ['step' => 1])
    <div class="flex w-full flex-col justify-center py-4">
        @isset($is_user_exist)
            @if ($is_user_exist)
                <p class="mb-4 px-8 text-sm text-white">Please fill this form to continue.</p>
                <form wire:submit.prevent="storeCustomerInfo" id="customer-data-form"
                    class="flex w-full flex-col items-center px-8">
                    <div class="flex w-full flex-col items-center">
                        <div class="mt-2 flex w-full flex-col gap-y-6">
                            <div>
                                <label for="phone_no" class="mb-2 block text-sm font-medium text-white">Phone Number</label>
                                <input type="text" id="phone_no" name="phone_no"
                                    class="{{ $errors->has('phone_no') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    wire:model.defer="phone_no" disabled />
                            </div>
                            <div>
                                <label for="name" class="mb-2 block text-sm font-medium text-white">Name</label>
                                <input type="text" id="name" name="name"
                                    class="{{ $errors->has('name') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    wire:model.defer="name" disabled />
                            </div>
                            <div>
                                <label for="nric" class="mb-2 block text-sm font-medium text-white">NRIC</label>
                                <input type="text" id="nric" nric="nric"
                                    class="{{ $errors->has('nric') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    wire:model.defer="nric" />
                                @error('nric')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="mb-2 block text-sm font-medium text-white">Email
                                    (Optional)</label>
                                <input type="email" id="email" email="email"
                                    class="{{ $errors->has('email') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    wire:model.defer="email" />
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <button type="submit" wire:loading.attr="disabled"
                        class="mb-2 me-2 mt-8 w-11/12 rounded-full bg-blue-500 px-5 py-2.5 text-center text-sm font-medium text-white transition-all hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300">Submit</button>
                </form>
            @else
                <p class="mb-4 px-8 text-sm text-white">Your phone number is not registered in our system. Please register
                    to continue.</p>
                <form id="register-form" class="flex w-full flex-col items-center px-8">
                    <div class="flex w-full flex-col items-center">
                        <div class="mt-2 flex w-full flex-col gap-y-6">
                            <div>
                                <label for="phone_no" class="mb-2 block text-sm font-medium text-white">Phone Number</label>
                                {{-- <x-phone-input
                                    class="{{ $errors->has('phone_no') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    id="phone_no" name="phone_no" model="phone_no" value="{{ $phone_no ?? '' }}"
                                    readonly /> --}}
                                <input id="country_code" type="hidden" wire:model.live="country_code">
                                <input type="text" id="phone_no" name="phone_no"
                                    class="{{ $errors->has('phone_no') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    wire:model.defer="phone_no" readonly />
                            </div>
                            <div>
                                <label for="name" class="mb-2 block text-sm font-medium text-white">Name</label>
                                <input type="text" id="name" name="name"
                                    class="{{ $errors->has('name') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    wire:model.defer="name" />
                            </div>
                            <div>
                                <label for="nric" class="mb-2 block text-sm font-medium text-white">NRIC</label>
                                <input type="text" id="nric" nric="nric"
                                    class="{{ $errors->has('nric') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    wire:model.defer="nric" />
                                @error('nric')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="mb-2 block text-sm font-medium text-white">Email
                                    (Optional)</label>
                                <input type="email" id="email" email="email"
                                    class="{{ $errors->has('email') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                    wire:model.defer="email" />
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="password" class="mb-2 block text-sm font-medium text-white">Password</label>
                                <input type="password" id="password" password="password"
                                    class="{{ $errors->has('password') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800" />
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <button type="submit"
                        class="mb-2 me-2 mt-8 w-11/12 rounded-full bg-blue-500 px-5 py-2.5 text-center text-sm font-medium text-white transition-all hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300">Register</button>
                </form>
            @endif
        @else
            <form id="check-user-form" class="flex w-full flex-col items-center px-8">
                <div class="flex w-full flex-col items-center">
                    <div class="mt-2 flex w-full flex-col gap-y-6">
                        <div>
                            <label for="phone_no" class="mb-2 block text-sm font-medium text-white">Phone Number</label>
                            <input type="number" id="phone_no" name="phone_no"
                                class="{{ $errors->has('phone_no') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                                wire:model.defer="phone_no" />
                            @error('phone_no')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                <button type="submit" wire:loading.attr="disabled"
                    class="mb-2 me-2 mt-8 w-11/12 rounded-full bg-blue-500 px-5 py-2.5 text-center text-sm font-medium text-white transition-all hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300">Continue</button>
            </form>
        @endisset
    </div>
</div>
@script
    <script>
        document.dispatchEvent(new Event('telDOMChanged'));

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
                phone: "phone_no",
                country: "country_code"

            }),
            onlyCountries: ['my'],
            countryOrder: ['my'],
            useFullscreenPopup: false,
        });


        // $wire.on('show-register-form', () => {
        //     $("#register-modal").show();
        // });

        // $wire.on('hide-register-form', () => {
        //     $("#register-modal").hide();
        // });

        $wire.on('show-loading', () => {
            showLoading();
        });

        $wire.on('hide-loading', () => {
            hideLoading();
        });

        $(document).ready(function() {

            let otpTimer = null;
            let attemptCount = 0; // Counter to track the number of OTP attempts

            $wire.on('init-tel-input', () => {
                if (!document.querySelector('.iti__country-container')) {
                    init_itl();
                }
            })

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

            $("#phone_no").blur(function() {
                const countryCode = iti.getSelectedCountryData().dialCode;
                if (countryCode === "60" && $("#phone_no").val().charAt(0) == '0') {
                    $("#phone_no").val($("#phone_no").val().slice(1));
                }
            })

            $("#check-user-form").submit(function(e) {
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

                $wire.checkUser(iti.getNumber(), iti.getSelectedCountryData().dialCode);
            })

            $(document).on('submit', '#register-form', function(e) {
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
                if ($('#name').val() == '') {

                    $("#loading").attr('wire:loading', true);
                    Swal.fire("Whoops!", "Please enter your name.", "warning");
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

                        return;
                    }

                    checkUserExists(iti.getNumber()).then(() => {
                        showOtpMethod();
                    });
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

                    const phone_no = $(document).find('#phone_no').val();
                    const country_code = $(document).find('#country_code').val();

                    // Prepare data object
                    const data = {
                        // phone_no: $('#phone_no').val(),
                        phone_no: phone_no.replace('+' + $('#country_code').val(), ''),
                        // country_code: '+' + iti.getSelectedCountryData().dialCode,
                        country_code: '+' + country_code,
                        display_name: $('#name').val(),
                        name: $('#name').val(),
                        password: $('#password').val(),
                        password_confirmation: $('#password').val(),
                    };

                    console.log({
                        data
                    })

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
                    name: $('#name').val(),
                    nric: $('#nric').val(),
                    email: $('#email').val(),
                    password: $('#password').val(),
                    password_confirmation: $('#password').val(),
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
                            const phone_no = $(document).find('#phone_no').val();
                            const country_code = $(document).find('#country_code').val();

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
                                        phone_no: phone_no.replace('+' + $('#country_code')
                                            .val(), ''),
                                        country_code: '+' + country_code,
                                        display_name: document.getElementById('name')
                                            .value,
                                        name: document.getElementById('name').value,
                                        password: document.getElementById(
                                            'password').value,
                                        password_confirmation: document.getElementById(
                                            'password').value,
                                    })
                                });

                            // console.log({
                            //     response
                            // });

                            // return;

                            if (!response.ok) {
                                const errorData = await response.json();
                                Swal.showValidationMessage(errorData.message ||
                                    "OTP verification failed");
                                throw new Error(errorData.message);
                            }

                            return $wire.storeCustomerInfo()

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
                                // window.location.reload();

                                // $("#register-form").hide();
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
        })
    </script>
@endscript
