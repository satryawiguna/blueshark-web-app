</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} | Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .iti {
            width: 100%;
            z-index: 9999;
        }

        .iti__search-input {
            padding: 8px;
        }

        .iti__selected-dial-code {
            color: {{ (bool) $page_settings['auth_form_dark_mode'] ? '#e5e7eb' : '#000' }};
            font-size: 0.875rem;
            line-height: 1.25rem;
        }

        .center-6 {
            left: 1.5rem;
            right: 1.5rem;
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

        {{ '' }}
    </style>
</head>

<body class="h-screen bg-[{{ $page_settings['auth_background_color'] }}]">
    <div class="flex h-full flex-col p-2 md:p-6 lg:flex-row">
        <!-- Left side with QR code and background -->
        @php
            switch ($page_settings['auth_qr_background_type']) {
                case 'default':
                    $qr_container_background = $page_settings['auth_qr_background_default'];
                    break;
                case 'image':
                    $qr_container_background = '';
                    if (config('ids-login.is_multi_tenant')) {
                        $qr_container_background_image =
                            'background-image: url(' . global_asset($page_settings['auth_qr_background_image']) . ');';
                    } else {
                        $qr_container_background_image =
                            'background-image: url(' . asset($page_settings['auth_qr_background_image']) . ');';
                    }
                    break;
                case 'color':
                    $qr_container_background = 'bg-[' . $page_settings['auth_qr_background_color'] . ']';
                    break;
                default:
                    $qr_container_background = $page_settings['auth_qr_background_default'];
                    break;
        } @endphp
        <div style="{{ $qr_container_background_image ?? '' }}"
            class="{{ $qr_container_background }} relative hidden flex-col space-y-6 rounded-[36px] px-8 py-6 lg:flex lg:w-3/4">
            <!-- Titles and QR code -->
            <div
                class="justify-{{ $page_settings['auth_header_alignment'] }} flex-{{ $page_settings['auth_header_direction'] }} absolute inset-x-0 top-6 flex flex-wrap items-center gap-x-4 gap-y-2 px-6">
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
                        <h1 class="text-4xl font-bold text-[{{ $page_settings['auth_primary_text_color'] }}]">
                            {{ $page_settings['auth_title1'] }}
                        </h1>
                    @endif
                    @if ($page_settings['auth_title2'])
                        <p class="text-[{{ $page_settings['auth_primary_text_color'] }}]">
                            {{ $page_settings['auth_title2'] }}</p>
                    @endif
                    @if ($page_settings['auth_subtitle'])
                        <p class="text-sm text-[{{ $page_settings['auth_primary_text_color'] }}]">
                            {{ $page_settings['auth_subtitle'] }}</p>
                    @endif
                </div>
            </div>
            <div
                class="items-{{ $page_settings['auth_qr_horizontal_alignment'] }} justify-{{ $page_settings['auth_qr_vertical_alignment'] }} flex flex-1 flex-col gap-y-3">
                <img src="{{ $qr_code_img }}" style="max-width: 230px;" alt="QR Code"
                    class="rounded-lg border-[16px] border-[{{ $page_settings['auth_qr_box_color'] }}] shadow-lg">
                <p class="text-center text-sm text-[{{ $page_settings['auth_secondary_text_color'] }}]">Scan the QR
                    Code
                    or <br>
                    enter your login credentials to continue.</p>
            </div>

            <div
                class="absolute bottom-0 left-0 rounded-tr-3xl bg-[{{ $page_settings['auth_background_color'] }}] p-4 text-xs text-[{{ $page_settings['auth_secondary_text_color'] }}]">
                Powered by IDS {{ get_package_version() }}
            </div>
        </div>

        <!-- Right side with login form -->
        <div class="flex flex-col items-center justify-center gap-y-4 p-2 sm:p-6 md:p-8 lg:w-1/2">
            <div>
                <h1 class="text-base font-bold text-[{{ $page_settings['auth_primary_text_color'] }}] md:text-4xl">
                    Forgot Password
                </h1>
            </div>
            <div style="{{ $qr_container_background_image ?? '' }}"
                class="{{ $qr_container_background }} relative flex w-full flex-col space-y-3 rounded-2xl p-4 md:max-w-md lg:hidden">
                <div class="flex justify-between">
                    <div
                        class="flex-{{ $page_settings['auth_header_direction'] }} flex items-center justify-start gap-x-4">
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
                                <h1 class="text-lg font-bold text-[{{ $page_settings['auth_primary_text_color'] }}]">
                                    {{ $page_settings['auth_title1'] }}
                                </h1>
                            @endif
                            @if ($page_settings['auth_title2'])
                                <p class= "text-sm text-[{{ $page_settings['auth_primary_text_color'] }}]">
                                    {{ $page_settings['auth_title2'] }}</p>
                            @endif
                            @if ($page_settings['auth_subtitle'])
                                <p class="text-xs text-[{{ $page_settings['auth_primary_text_color'] }}]">
                                    {{ $page_settings['auth_subtitle'] }}</p>
                            @endif
                        </div>
                    </div>
                    <img src="{{ $qr_code_img }}" id="small-qr" style="max-width: 65px;" alt="QR Code"
                        class="rounded-lg border-[6px] border-[{{ $page_settings['auth_qr_box_color'] }}] shadow-lg">
                </div>
                <p class="text-center text-[10px] text-[{{ $page_settings['auth_secondary_text_color'] }}]">Scan the QR
                    Code or
                    enter your login credentials to continue.</p>
            </div>
            <div class="flex w-full flex-col md:max-w-md">
                <div
                    class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#141414]' : 'bg-white' }} z-10 rounded-2xl p-4 shadow-lg md:rounded-[36px] md:p-8">

                    <div class="mb-4 text-center text-xs text-gray-500 sm:text-sm">
                        <span class="mb-4 inline-block md:mb-0">Enter your phone number below. We will send an OTP to
                            reset
                            your password.</span>
                    </div>
                    <form id="forgot-password" method="POST" autocomplete="nope">
                        @if (session('message'))
                            <div class="relative mb-4 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700"
                                role="alert">
                                <strong class="font-bold">Error!</strong>
                                <span class="block sm:inline">{{ session('message') }}</span>
                            </div>
                        @endif

                        <!-- Phone Input -->
                        <div id="phoneField" class="mx-auto mb-8 max-w-sm">
                            <label for="phone_no"
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'text-white' : 'text-neutral-900' }} mb-2 block text-sm font-bold">Phone
                                Number</label>
                            <input type="tel" id="phone_no" name="phone_no" required
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#1C1C1D] text-gray-200 ' : 'bg-white text-neutral-900' }} block w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                            @error('phone_no')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mx-auto mb-4 max-w-sm">
                            <button type="submit"
                                class="w-full rounded-md bg-[{{ $page_settings['auth_color_theme'] }}] p-3 text-sm text-[{{ $page_settings['button_color_label'] }}] hover:bg-[{{ $page_settings['auth_color_theme'] }}] focus:outline-none focus:ring-2 focus:ring-[{{ $page_settings['auth_color_theme'] }}] md:text-base">
                                Request OTP
                            </button>
                        </div>

                    </form>
                </div>
                <div
                    class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#0C0C0C]' : 'bg-white' }} -mt-10 w-full rounded-2xl px-3 pb-8 pt-16 md:max-w-md md:rounded-b-[36px]">
                    <div class="text-center text-xs text-gray-500 sm:text-sm">
                        <a href="{{ route('login') }}"
                            class="{{ $page_settings['auth_form_dark_mode'] ? 'hover:text-white' : 'hover:text-neutral-900' }} cursor-pointer px-5 py-2 underline transition-all">Back
                            to Login
                            Page</a>
                    </div>
                </div>
            </div>
            <div
                class="mt-auto p-4 text-center text-xs text-[{{ $page_settings['auth_secondary_text_color'] }}] lg:hidden">
                Powered by IDS
            </div>
        </div>
    </div>

    <div id="qr-modal"
        class="bg-[{{ $page_settings['auth_background_color'] }}]/75 fixed inset-0 z-50 flex hidden items-center justify-center p-6 lg:hidden">
        <div class="flex w-full flex-col items-center justify-between gap-y-6 rounded-3xl bg-[#F1F1F1] p-4 md:max-w-md">
            <div class="text-center">
                <h1 class="text-lg font-bold">QR Code</h1>
                <p class="text-xs text-[#888888]">Scan the QR Code to continue.</p>
            </div>
            <img src="{{ $qr_code_img }}" id="small-qr" style="max-width: 180px;" alt="QR Code"
                class="rounded-lg border-[12px] border-white shadow-lg">
            <div class="w-full px-6">
                <button id="close-qr-modal"
                    class="w-full rounded-md bg-[{{ $page_settings['auth_color_theme'] }}] px-4 py-2 text-sm text-white hover:bg-[{{ $page_settings['auth_color_theme'] }}] focus:outline-none focus:ring-2 focus:ring-[{{ $page_settings['auth_color_theme'] }}]">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script type="module">
        import preline from 'https://cdn.jsdelivr.net/npm/preline@2.6.0/+esm';
        // You can now use Preline features in your script
    </script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/intlTelInput.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            onlyCountries: ['my', 'sg', 'id', 'th', 'vn', 'ph', 'kh', 'la', 'mm', 'bn'],
            countryOrder: ['my', 'sg', 'id', 'th', 'vn', 'ph', 'kh', 'la', 'mm', 'bn'],
            useFullscreenPopup: false,
        });

        $(document).ready(function() {
            let otpTimer = null;
            let attemptCount = 0; // Counter to track the number of OTP attempts

            $('#forgot-password').submit(function(e) {
                e.preventDefault();

                // Check if phone number is valid
                const isValid = iti.isValidNumber();

                if (!isValid) {
                    Swal.fire("Whoops!",
                        "The phone number you entered is invalid. Please verify it before submitting.",
                        "warning");
                    return false;
                }

                // SweetAlert for OTP method selection
                showOtpMethod();
            });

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
                    title: 'OTP Method',
                    html: `
						<p>Choose the method you want to receive the OTP sent to ` + iti.getNumber() + `.</p>
						<br /><br />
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
                    $('#otp-btns').hide(); // Hide buttons after selection

                    const method = $(this).data('method');
                    attemptCount++; // Increment attempt count on each selection

                    const phone_no = iti.getNumber();

                    // Prepare data object
                    const data = {
                        phone_no: phone_no,
                    };

                    if (method === 'whatsapp') {
                        data.is_whatsapp = true;
                    } else if (method === 'call') {
                        data.is_phone = true;
                    }

                    // Call IDS using AJAX
                    $.ajax({
                        url: "{{ config('ids-login.host') }}/api/forgot_password/request_otp",
                        type: "POST",
                        headers: {
                            'Authorization': 'Bearer {{ $bearer_token }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        data: JSON.stringify(data),
                        success: function(response) {

                            Swal.hideLoading();
                            $('#otp-btns').show(); // Show buttons after response

                            console.log(response);
                            showOtpInput(method);
                        },
                        error: function(xhr, status, error) {

                            Swal.hideLoading();
                            $('#otp-btns').show(); // Show buttons after response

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
                    title: `OTP has been sent to ${iti.getNumber()} via ${method}`,
                    html: `
						<input type="text" id="otp" class="swal2-input" placeholder="Enter OTP">
						<input type="password" id="new_password" class="swal2-input" placeholder="Enter New Password">
					`,
                    showCancelButton: false,
                    confirmButtonText: 'Verify',
                    showLoaderOnConfirm: true,
                    footer: '<button id="request-new-otp" class="btn btn-secondary" disabled>Request New OTP (0:30)</button>',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    preConfirm: async () => {
                        const otp = document.getElementById('otp').value;
                        const newPassword = document.getElementById('new_password').value;

                        if (!otp || !newPassword) {
                            Swal.showValidationMessage('Please enter both OTP and new password');
                            return false;
                        }

                        try {
                            const response = await $.ajax({
                                url: "{{ config('ids-login.host') }}/api/forgot_password",
                                type: "PUT",
                                headers: {
                                    'Authorization': 'Bearer {{ $bearer_token }}',
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                },
                                data: JSON.stringify({
                                    otp,
                                    password: newPassword,
                                    password_confirmation: newPassword,
                                    phone_no: iti.getNumber()
                                })
                            });

                            Swal.fire('Verified!',
                                'Your OTP has been verified and password has been reset.', 'success'
                            ).then(() => {
                                window.location.href = "{{ route('login') }}";
                            });
                        } catch (xhr) {
                            Swal.showValidationMessage(xhr.responseJSON?.message ||
                                "An error occurred. Please try again.");
                            return false;
                        }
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
