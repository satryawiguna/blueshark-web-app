</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} | Register</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">


    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .iti {
            width: 100%;
            z-index: 2;
        }

        .iti__search-input {
            padding: 8px;
        }


        .iti__selected-dial-code {
            color: {{ (bool) $page_settings['auth_form_dark_mode'] ? '#e5e7eb' : '#000' }};
            font-size: 0.875rem;
            line-height: 1.25rem;
        }

        .swal2-popup .btn-primary {
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .swal2-popup .btn-primary:hover {
            background-color: #0056b3;
        }

        .swal2-popup .btn-primary i {
            font-size: 18px;
        }

        .swal2-title {
            color: #0B0506;
        }

        .swal2-description {
            color: #888888;
            font-size: 0.875rem;
        }

        .swal2-html-container {
            padding-top: 0px;
        }

        .swal2-subtitle {
            color: #212121;
            font-weight: 500;
            font-size: 1rem;
        }

        .btn-secondary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .swal2-confirm {
            background-color: {{ config('ids-login.ids_auth_page.auth_color_theme') }};
            color: #fff;
        }

        #swal2-input {
            text-align: center;
        }

        #captcha-container {
            margin-bottom: 10px;
        }

        .rc-anchor-light {
            background: #1C1C1D !important;
            color: #fff !important;
        }

        {{ '' }}
    </style>
</head>

<body class="h-screen bg-[{{ $page_settings['auth_background_color'] }}]">

    <div class="flex h-full flex-col lg:flex-row lg:justify-between">
        <!-- Left side with QR code and background -->
        <div class="flex flex-col justify-between space-y-6 p-4 md:p-10 lg:w-4/12">
            <div class="flex flex-col gap-y-12">
                <div class="flex items-center gap-x-4">
                    @if ($page_settings['auth_logo'] && $page_settings['auth_show_logo'])
                        @if (config('ids-login.is_multi_tenant'))
                            <img src="{{ global_asset($page_settings['auth_logo']) }}"
                                alt="{{ $page_settings['auth_title1'] }} Logo"
                                class="h-[{{ $page_settings['auth_logo_height'] }}%] w-[{{ $page_settings['auth_logo_width'] }}%]">
                        @else
                            <img src="{{ asset($page_settings['auth_logo']) }}"
                                alt="{{ $page_settings['auth_title1'] }} Logo"
                                class="h-[{{ $page_settings['auth_logo_height'] }}%] w-[{{ $page_settings['auth_logo_width'] }}%]">
                        @endif
                    @endif
                    <div>
                        @if ($page_settings['auth_title1'])
                            <h1 class="text-2xl font-bold text-[{{ $page_settings['auth_primary_text_color'] }}]">
                                {{ $page_settings['auth_title1'] }}
                            </h1>
                        @endif
                        @if ($page_settings['auth_title2'])
                            <p class= "text-[{{ $page_settings['auth_primary_text_color'] }}]">
                                {{ $page_settings['auth_title2'] }}</p>
                        @endif
                        @if ($page_settings['auth_subtitle'])
                            <p class="text-xs text-[{{ $page_settings['auth_primary_text_color'] }}]">
                                {{ $page_settings['auth_subtitle'] }}</p>
                        @endif
                    </div>
                </div>
                <div>
                    <h2 class="text-base text-[{{ $page_settings['auth_primary_text_color'] }}] md:text-lg">New Here? —
                    </h2>
                    <h1 class="mb-1 text-2xl font-bold text-[{{ $page_settings['auth_color_theme'] }}] md:text-4xl">
                        Register <span class="text-[{{ $page_settings['auth_primary_text_color'] }}]">to Start</span>
                    </h1>
                </div>
            </div>

            <div class="hidden flex-col gap-y-6 md:flex">
                <div class="text-xs text-[{{ $page_settings['auth_primary_text_color'] }}] sm:text-sm">
                    <span class="mb-4 inline-block md:mb-0">Already have an account?</span>
                    <a href="{{ route('login') }}"
                        class="bg-[{{ $page_settings['auth_color_theme'] }}]/30 cursor-pointer rounded-full px-5 py-2 text-[{{ $page_settings['button_color_label'] }}] transition-all hover:text-white">Login
                        here</a>
                </div>
                <div class="text-sm text-[{{ $page_settings['auth_secondary_text_color'] }}]">
                    <p>Powered by IDS</p>
                </div>
            </div>
        </div>

        <!-- Right side with login form -->
        <div class="flex items-center p-4 md:justify-center md:p-8 lg:w-6/12">
            <div
                class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#141414]' : 'bg-white' }} w-full max-w-3xl rounded-lg p-8 shadow-lg">
                <form id="register" method="POST" autocomplete="nope" class="grid grid-cols-2 gap-4 md:gap-6">
                    @if (session('message'))
                        <div class="relative mb-4 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700"
                            role="alert">
                            <strong class="font-bold">Error!</strong>
                            <span class="block sm:inline">{{ session('message') }}</span>
                        </div>
                    @endif
                    <!-- Fullname Input -->
                    <div id="nameField" class="col-span-full mb-4">
                        <label for="fullname"
                            class="{{ $page_settings['auth_form_dark_mode'] ? 'text-white' : 'text-neutral-900' }} mb-2 block text-sm font-bold">Full
                            Name</label>
                        <input type="text" id="fullname" name="fullname"
                            class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#1C1C1D] text-gray-200 ' : 'bg-white text-neutral-900' }} block w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                            placeholder="John Doe">
                    </div>

                    <!-- Phone Input -->
                    <div id="phoneField" class="col-span-full mb-4 max-w-sm md:col-span-1">
                        <label for="phone_no"
                            class="{{ $page_settings['auth_form_dark_mode'] ? 'text-white' : 'text-neutral-900' }} mb-2 block text-sm font-bold">Phone
                            Number</label>
                        <input type="tel" id="phone_no" name="phone_no" value="{{ old('phone_no') }}" required
                            class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#1C1C1D] text-gray-200 ' : 'bg-white text-neutral-900' }} block w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                    </div>

                    <!-- Form Group -->
                    <div class="col-span-full mb-4 max-w-sm md:col-span-1">
                        <label
                            class="{{ $page_settings['auth_form_dark_mode'] ? 'text-white' : 'text-neutral-900' }} mb-2 block text-sm font-bold">Password</label>
                        <div class="relative">
                            <input id="hs-toggle-password" type="password" required name="password"
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#1C1C1D] text-gray-200 ' : 'bg-white text-neutral-900' }} block w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                                placeholder="Enter password">
                            <button type="button"
                                data-hs-toggle-password='{
								"target": "#hs-toggle-password"
								}'
                                class="absolute inset-y-0 end-0 z-20 flex cursor-pointer items-center rounded-e-md px-3 text-gray-400 focus:text-blue-600 focus:outline-none">
                                <svg class="size-3.5 shrink-0" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                    <path class="hs-password-active:hidden"
                                        d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68">
                                    </path>
                                    <path class="hs-password-active:hidden"
                                        d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61">
                                    </path>
                                    <line class="hs-password-active:hidden" x1="2" x2="22" y1="2"
                                        y2="22"></line>
                                    <path class="hs-password-active:block hidden"
                                        d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                    <circle class="hs-password-active:block hidden" cx="12" cy="12" r="3">
                                    </circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div id="captcha-container" class="g-recaptcha"
                        data-sitekey="6Les17UqAAAAAIS7mJxZH1_FM7JK6_xMOd0gMZnW"></div>
                    <!-- End Form Group -->

                    <div class="col-span-full mb-4">
                        <button type="submit"
                            class="w-full rounded-md bg-[{{ $page_settings['auth_color_theme'] }}] p-3 text-sm text-white hover:bg-[{{ $page_settings['auth_color_theme'] }}] focus:outline-none focus:ring-2 focus:ring-[{{ $page_settings['auth_color_theme'] }}] md:text-base">
                            Register
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <div class="flex flex-col gap-y-6 p-4 md:hidden">
            <div class="text-xs text-gray-500 sm:text-sm">
                <span class="mb-4 inline-block md:mb-0">Already have an account?</span>
                <a href="{{ route('login') }}"
                    class="bg-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}]/30 cursor-pointer rounded-full px-5 py-2 text-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] transition-all hover:text-white">Login
                    here</a>
            </div>
            <div class="text-sm text-gray-600">
                <p>Powered by IDS</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <script type="module">
        import preline from 'https://cdn.jsdelivr.net/npm/preline@2.6.0/+esm';
        // You can now use Preline features in your script
    </script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/intlTelInput.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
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

        $(document).ready(function() {
            let otpTimer = null;
            let attemptCount = 0; // Counter to track the number of OTP attempts

            // Initially hide CAPTCHA
            $('#captcha-container').hide();

            // Listen for country code changes
            $("#phone_no").on("countrychange", function() {
                const countryCode = iti.getSelectedCountryData().dialCode;

                // Show or hide CAPTCHA based on the selected country code
                if (countryCode === "60") {
                    $('#captcha-container').hide(); // Hide CAPTCHA for Malaysia
                } else {
                    $('#captcha-container').show(); // Show CAPTCHA for other countries
                }
            });

            $('#register').submit(function(e) {
                e.preventDefault();

                // Check if phone number is valid
                const isValid = iti.isValidNumber();

                if (!isValid) {
                    Swal.fire("Whoops!",
                        "The phone number you entered is invalid. Please verify it before submitting.",
                        "warning");
                    return false;
                }

                //validate name and password
                if ($('#fullname').val() == '') {
                    Swal.fire("Whoops!", "Please enter your fullname.", "warning");
                    return false;
                }

                if ($('#hs-toggle-password').val() == '') {
                    Swal.fire("Whoops!", "Please enter your password.", "warning");
                    return false;
                }

                checkUserExists(iti.getNumber()).then(() => {
                    let captchaToken = '';
                    if ($('#captcha-container').is(":visible")) {
                        let captchaResponse = grecaptcha.getResponse();

                        if (!captchaResponse) {
                            Swal.fire("Error!", "Please complete the reCAPTCHA verification.",
                                "error");
                            return false;
                        }

                        verifyCaptchaToken(captchaResponse, function(isTokenValid) {
                            if (isTokenValid) {
                                showOtpMethod();
                            } else {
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

                            return false;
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
								<i class="fas fa-sms"></i> SMS
							</button>
							<button id="whatsapp" data-method="whatsapp" class="btn btn-primary" style="background-color: #25d366 !important;">
								<i class="fab fa-whatsapp"></i> Whatsapp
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
                        phone_no: $('#phone_no').val(),
                        country_code: '+' + iti.getSelectedCountryData().dialCode,
                        display_name: $('#fullname').val(),
                        name: $('#fullname').val(),
                        password: $('#hs-toggle-password').val(),
                        password_confirmation: $('#hs-toggle-password').val(),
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
                                        phone_no: document.getElementById('phone_no').value,
                                        country_code: '+' + iti.getSelectedCountryData()
                                            .dialCode,
                                        display_name: document.getElementById('fullname')
                                            .value,
                                        name: document.getElementById('fullname').value,
                                        password: document.getElementById(
                                            'hs-toggle-password').value,
                                        password_confirmation: document.getElementById(
                                            'hs-toggle-password').value,
                                    })
                                });

                            if (!response.ok) {
                                const errorData = await response.json();
                                Swal.showValidationMessage(errorData.message ||
                                    "OTP verification failed");
                                throw new Error(errorData.message);
                            }

                            return await response.json();
                        } catch (error) {
                            Swal.showValidationMessage(`Request failed: ${error.message}`);
                            throw error;
                        }
                    },
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire('Verified!', 'Your OTP has been verified and registration is success.',
                                'success')
                            .then(() => {
                                window.location.href = "{{ route('login') }}";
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
        });
    </script>
</body>

</html>
