</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            class="{{ $qr_container_background }} relative hidden flex-col space-y-6 rounded-[36px] bg-cover bg-center bg-no-repeat px-8 py-6 lg:flex lg:w-3/4">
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
        <div class="flex flex-col items-center justify-center gap-y-2 p-2 sm:p-6 md:gap-y-6 md:p-8 lg:w-1/2">
            <div class="w-full md:max-w-md">
                <h2 class="text-base text-[{{ $page_settings['auth_primary_text_color'] }}] md:text-lg">Welcome —</h2>
                <h1
                    class="mb-1 text-left text-2xl font-bold text-[{{ $page_settings['auth_color_theme'] }}] md:text-4xl">
                    Login <span class="text-[{{ $page_settings['auth_primary_text_color'] }}]">to Begin</span>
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
                    <!-- Toggle Switch -->
                    <!-- Toggle Switch -->


                    {{-- <div class="flex items-center justify-center mb-6">
                        <label class="relative flex overflow-hidden border border-gray-200 rounded-lg cursor-pointer">
                            <!-- Peer input -->
                            <input id="toggleEmailPhone" type="checkbox" class="sr-only peer" onchange="toggleInput()" />
    
                            <div
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'peer-checked:bg-[#1C1C1D]' : 'peer-checked:bg-white peer-checked:text-[' . $page_settings['auth_color_theme'] . ']' }} bg-[{{ $page_settings['auth_color_theme'] }}] px-4 py-2 text-sm font-medium text-[{{ $page_settings['button_color_label'] }}] transition-colors duration-200">
                                Phone Number
                            </div>
    
                            <div
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#1C1C1D] text-white' : 'bg-white text-[' . $page_settings['auth_color_theme'] . ']' }} px-4 py-2 text-sm font-medium transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                Email
                            </div>
    
                        </label>
                    </div> --}}
                    <!-- End Toggle Switch -->

                    <form action="{{ route('login') }}" method="POST" autocomplete="nope">
                        @csrf
                        @if (session('message'))
                            <div class="relative mb-4 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700"
                                role="alert">
                                <strong class="font-bold">Error!</strong>
                                <span class="block sm:inline">{{ session('message') }}</span>
                            </div>
                        @endif
                        @if (isset($_GET['register']) && $_GET['register'] == 'false')
                            <div class="relative mb-4 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700"
                                role="alert">
                                <strong class="font-bold">Whoops!</strong>
                                <span class="block sm:inline">Your phone number already registered. Please login with
                                    your
                                    phone number.</span>
                            </div>
                        @endif
                        <!-- Email Input -->
                        {{-- <div id="emailField" class="hidden max-w-sm mx-auto mb-8">
                            <label for="email"
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'text-white' : 'text-neutral-900' }} mb-2 block text-sm font-bold">Email</label>
                            <input type="email" id="email" name="email"
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#1C1C1D] text-gray-200 ' : 'bg-white text-neutral-900' }} block w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                                placeholder="name@email.com">
                            @error('email')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div> --}}

                        @php
                            if (isset($_GET['phone_no'])) {
                                $phone_no = $_GET['phone_no'];
                            } else {
                                $phone_no = '';
                            }
                        @endphp

                        <!-- Phone Input -->
                        <div id="phoneField" class="mx-auto mb-8 max-w-sm">
                            <label for="phone_no"
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'text-white' : 'text-neutral-900' }} mb-2 block text-sm font-bold">Phone
                                Number</label>
                            <input type="tel" id="phone_no" name="phone_no"
                                value="{{ old('phone_no') ?? $phone_no }}" required
                                class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#1C1C1D] text-gray-200 ' : 'bg-white text-neutral-900' }} block w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                            @error('phone_no')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Form Group -->
                        <div class="mx-auto mb-8 max-w-sm">
                            <div class="mb-2 flex items-center justify-between">
                                <label
                                    class="{{ $page_settings['auth_form_dark_mode'] ? 'text-white' : 'text-neutral-900' }} block text-sm font-bold">Password</label>
                                <a href="{{ route('password.request') }}"
                                    class="text-sm text-[{{ $page_settings['auth_color_theme'] }}]">Forgot
                                    Password?</a>
                            </div>
                            <div class="relative">
                                <input id="hs-toggle-password" type="password" required name="password"
                                    class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#1C1C1D] text-gray-200 ' : 'bg-white text-neutral-900' }} block w-full rounded-lg border border-gray-300 py-3 pe-10 ps-4 text-sm focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                                    placeholder="Enter password">
                                <button type="button"
                                    data-hs-toggle-password='{
                                        "target": "#hs-toggle-password"
                                        }'
                                    class="absolute inset-y-0 end-0 z-20 flex cursor-pointer items-center rounded-e-md px-3 text-gray-400 focus:text-blue-600 focus:outline-none">
                                    <svg class="size-3.5 shrink-0" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24">
                                        </path>
                                        <path class="hs-password-active:hidden"
                                            d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68">
                                        </path>
                                        <path class="hs-password-active:hidden"
                                            d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61">
                                        </path>
                                        <line class="hs-password-active:hidden" x1="2" x2="22"
                                            y1="2" y2="22"></line>
                                        <path class="hs-password-active:block hidden"
                                            d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                        <circle class="hs-password-active:block hidden" cx="12" cy="12"
                                            r="3">
                                        </circle>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- End Form Group -->

                        <div class="mx-auto mb-4 max-w-sm">
                            <button type="submit"
                                class="w-full rounded-md bg-[{{ $page_settings['auth_color_theme'] }}] p-3 text-sm text-[{{ $page_settings['button_color_label'] }}] hover:bg-[{{ $page_settings['auth_color_theme'] }}] focus:outline-none focus:ring-2 focus:ring-[{{ $page_settings['auth_color_theme'] }}] md:text-base">
                                Login
                            </button>
                        </div>

                    </form>
                </div>
                <div
                    class="{{ $page_settings['auth_form_dark_mode'] ? 'bg-[#0C0C0C]' : 'bg-white' }} -mt-10 w-full rounded-2xl px-3 pb-8 pt-16 md:max-w-md md:rounded-b-[36px]">
                    <div class="text-center text-xs text-gray-500 sm:text-sm">
                        <span class="mb-4 inline-block md:mb-0">Don't
                            have
                            an account?</span>
                        {{-- <br class="sm:hidden"> --}}
                        <a href="{{ route('register') }}"
                            class="bg-[{{ $page_settings['auth_color_theme'] }}]/30 cursor-pointer rounded-full px-5 py-2 text-[{{ $page_settings['auth_color_theme'] }}] transition-all hover:text-white">Register
                            here</a>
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
        <div
            class="flex w-full flex-col items-center justify-between gap-y-6 rounded-3xl bg-[#F1F1F1] p-4 md:max-w-md">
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

    <!-- Footer -->
    <script type="module">
        import preline from 'https://cdn.jsdelivr.net/npm/preline@2.6.0/+esm';
        // You can now use Preline features in your script
    </script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/intlTelInput.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- <script src="{{ url('ids-login/echo.js') }}"></script> --}}
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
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

        function toggleInput() {
            const isEmail = document.getElementById('toggleEmailPhone').checked;

            const emailField = document.getElementById('email');
            const phoneField = document.getElementById('phone_no');

            if (isEmail) {
                // Show email field, hide phone field
                emailField.closest('.max-w-sm').classList.remove('hidden');
                phoneField.closest('.max-w-sm').classList.add('hidden');

                // Set email as required, remove required from phone
                emailField.setAttribute('required', 'required');
                phoneField.removeAttribute('required');
            } else {
                // Show phone field, hide email field
                phoneField.closest('.max-w-sm').classList.remove('hidden');
                emailField.closest('.max-w-sm').classList.add('hidden');

                // Set phone as required, remove required from email
                phoneField.setAttribute('required', 'required');
                emailField.removeAttribute('required');
            }
        }
    </script>
    <script>
        var pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", {
            cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
            encrypted: true,
            wsHost: "{{ env('PUSHER_HOST') }}",
            wssPort: "{{ env('PUSHER_PORT') }}",
            app_id: "{{ env('PUSHER_APP_ID') }}"
        });

        var channel = pusher.subscribe('{{ $response['data']['socket_channel'] }}');
        channel.bind('qr_login', function(data) {
            console.log('===Login Data Start===');
            console.log(data);

            get_result();
            console.log('===Login Data END===');
        });
        pusher.connection.bind('connected', function() {
            console.log('Pusher connected');
        });

        pusher.connection.bind('error', function(err) {
            console.error('Pusher connection error:', err);
        });

        // var t;
        // $(document).ready(function() {
        //     // Use websocket
        // 	login_echo = new Echo({
        // 		broadcaster: "pusher",
        // 		key: "{{ env('PUSHER_APP_KEY') }}",
        // 		cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
        // 		encrypted: true,
        // 		wsHost: "{{ env('PUSHER_HOST') }}",
        // 		wssPort: "{{ env('PUSHER_PORT') }}",
        // 		app_id: "{{ env('PUSHER_APP_ID') }}",
        // 	});

        // 	console.log("Login echo instance created:", login_echo);

        // 	login_echo.channel('QrLogin') // Ensure this matches your backend broadcast channel name
        // 	    .listen('.QrLogin', function(e) { // Ensure this matches the event name ('.QrLogin')
        // 	        console.log("New Message received:", e);

        // 	        let message = e.message;
        // 	        if (message === "login_success") {
        // 	            get_result(); // Call your custom function on success
        // 	        }
        // 	    });
        // });

        function get_result() {
            console.log("Checking result");
            $.ajax({
                dataType: "json",
                url: "qr_login/status",
                data: {
                    session_id: "{{ isset($response['data']) ? $response['data']['id'] : '' }}",
                },
                success: function(result, status, xhr) {
                    if (xhr.status == 200) {
                        // console.log(result);
                        window.location = result.goto;
                    }
                },
                error: function(xhr) {
                    if (xhr.status == 403) {
                        let resp = JSON.parse(xhr.responseText);
                        window.location = resp.goto;
                    }
                },
            });
        }
    </script>
    <script>
        let smallQr = document.getElementById('small-qr');
        let qrModal = document.getElementById('qr-modal');
        let closeQrModal = document.getElementById('close-qr-modal');

        smallQr.addEventListener('click', () => {
            qrModal.classList.remove('hidden');
        });

        closeQrModal.addEventListener('click', () => {
            qrModal.classList.add('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!qrModal.contains(e.target) && !smallQr.contains(e.target)) {
                qrModal.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
