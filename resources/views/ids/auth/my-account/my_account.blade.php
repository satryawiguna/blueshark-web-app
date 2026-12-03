</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ env('APP_NAME') }} | @lang('ids-login::ids.my_account')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0,0,0);
            background-color: rgba(0,0,0,0.4);
            padding-top: 60px;
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

		.iti {
			width: 100%;
			z-index: 2;
		}

		.iti__search-input {
			padding: 8px;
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
			color : #fff;
		}

		#swal2-input {
			text-align: center;
		}

		.captcha-container {
			margin-bottom: 10px;
		}

	</style>
</head>

<body class="h-screen bg-gray-100">

    <div class="flex h-full flex-col lg:flex-row">
        <!-- Left side with QR code and background -->
        {{-- <div class="lg:w-1/2 bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] flex flex-col justify-center items-center p-8 space-y-6">
            <!-- Titles and QR code -->
            @if (config('ids-login.ids_my_account_page.my_account_title1'))
                <h1 class="text-4xl font-bold text-white">
                    {{ config('ids-login.ids_my_account_page.my_account_title1') }}
                </h1>
            @endif
            @if (config('ids-login.ids_my_account_page.my_account_title2'))
                <h2 class="text-2xl font-bold text-white">
                    {{ config('ids-login.ids_my_account_page.my_account_title2') }}
                </h2>
            @endif
            @if (config('ids-login.ids_my_account_page.my_account_subtitle'))
                <p class="text-white">
                    {{ config('ids-login.ids_my_account_page.my_account_subtitle') }}
                </p>
            @endif
        </div> --}}

        <!-- Right side with login form -->
        <div class="lg:w-full flex justify-center items-center p-8 w-full">
            <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
                <h1 class="text-center text-2xl font-bold text-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] mb-1">
{{--                    {{ config('ids-login.ids_my_account_page.my_account_title') }}--}}
                    @lang('ids-login::ids.my_account')
                </h1>
                <p class="text-center mb-6 mt-4">
{{--                    {{ config('ids-login.ids_my_account_page.my_account_subtitle') }}--}}
                    @lang('ids-login::ids.manage_your_account')
                </p>
                <div class="flex justify-center relative">
                    <div class="relative inline-block">
                        <img class="inline-block size-[120px] rounded-full" src="{{ $profile_picture??'/ids-login/img/profile.jpg' }}" alt="@lang('ids-login::ids.avatar')">
                        <button onclick="openFilePicker()" class="absolute bottom-0 right-0 inline-flex items-center px-2 py-2 bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white text-sm font-medium rounded-full shadow-sm hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="mt-6 relative">
                    <label for="name" class="block text-sm font-medium text-gray-700">@lang('ids-login::ids.display_name')</label>
                    <input type="text" id="name" name="name" value="{{auth()->user()->name}}" readonly class="mt-1 block w-full border-0 border-b-2 border-gray-300 focus:border-indigo-500 focus:ring-0 sm:text-sm bg-transparent cursor-not-allowed p-2">
                    <button onclick="openEditNameModal()" class="absolute top-3 right-0 inline-flex items-center px-2 py-2 bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white text-sm font-medium rounded-full shadow-sm hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                        </svg>
                    </button>
                </div>
                <div class="mt-6 relative">
                    <label for="phone" class="block text-sm font-medium text-gray-700">@lang('ids-login::ids.phone_number')</label>
                    <input type="tel" id="phone" name="phone" value="{{auth()->user()->phone_no}}" readonly class="mt-1 block w-full border-0 border-b-2 border-gray-300 focus:border-indigo-500 focus:ring-0 sm:text-sm bg-transparent cursor-not-allowed p-2">
                    <button onclick="openEditPhoneNumberModal()" class="absolute top-3 right-0 inline-flex items-center px-2 py-2 bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white text-sm font-medium rounded-full shadow-sm hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                        </svg>
                    </button>
                </div>
                <div class="mt-6 relative">
                    <label for="email" class="block text-sm font-medium text-gray-700">@lang('ids-login::ids.email')</label>
                    <input type="email" id="email" name="email" value="{{auth()->user()->email}}" readonly class="mt-1 block w-full border-0 border-b-2 border-gray-300 focus:border-indigo-500 focus:ring-0 sm:text-sm bg-transparent cursor-not-allowed p-2">
                    <button onclick="openEditEmailModal()" class="absolute top-3 right-0 inline-flex items-center px-2 py-2 bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white text-sm font-medium rounded-full shadow-sm hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                        </svg>
                    </button>
                </div>

                <div class="mt-6 relative">
                    <label for="password" class="block text-sm font-medium text-gray-700">@lang('ids-login::ids.change_password')</label>
                    <input type="password" id="password" name="password" value="********" readonly class="mt-1 block w-full border-0 border-b-2 border-gray-300 focus:border-indigo-500 focus:ring-0 sm:text-sm bg-transparent cursor-not-allowed p-2">
                    <button onclick="openEditPasswordModal()" class="absolute top-3 right-0 inline-flex items-center px-2 py-2 bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white text-sm font-medium rounded-full shadow-sm hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                        </svg>
                    </button>
                </div>
                <div class="mt-6 relative mb-6">
                    <label for="language" class="block text-sm font-medium text-gray-700">@lang('ids-login::ids.language')</label>
                    <input type="text" id="language" name="language" value="{{ app()->getLocale() }}" readonly class="mt-1 block w-full border-0 border-b-2 border-gray-300 focus:border-indigo-500 focus:ring-0 sm:text-sm bg-transparent cursor-not-allowed p-2">
                    <button onclick="openEditLanguageModal()" class="absolute top-3 right-0 inline-flex items-center px-2 py-2 bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white text-sm font-medium rounded-full shadow-sm hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                        </svg>
                    </button>
                </div>

                <div class="mt-8 mb-4">
                    <button type="button" onclick="window.history.back()" class="w-full py-2 px-4 bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-[{{ config('ids-login.ids_my_account_page.button_color_label') }}] font-semibold rounded-lg shadow-md hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7-7-7 7 7 7"></path>
                        </svg>
                        @lang('ids-login::ids.go_back')
                    </button>
                </div>

            </div>
        </div>
    </div>
    @include('ids-login::my-account.modals-old-backup.edit-display_name-modal')
    @include('ids-login::my-account.modals-old-backup.edit-phone_number-modal')
    @include('ids-login::my-account.modals-old-backup.edit-email-modal')
    @include('ids-login::my-account.modals-old-backup.edit-password-modal')
    @include('ids-login::my-account.modals-old-backup.edit-language-modal')
    @include('ids-login::my-account.modals-old-backup.edit-display_picture-modal')
    <!-- Footer -->
    <div class="absolute bottom-4 left-4 text-sm text-white">
        @lang('ids-login::ids.powered_by_ids')
    </div>
    <script type="module">
        import preline from 'https://cdn.jsdelivr.net/npm/preline@2.6.0/+esm';
        // You can now use Preline features in your script
    </script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/intlTelInput.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

    <script>
        const input = document.querySelector('#phone_number');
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
            formatOnDisplay:false,
            strictMode : true,
            hiddenInput: (input) => ({
                phone: "phone_full",
                country: "country_code"

            }),
            onlyCountries: [],
            countryOrder: ['my', 'sg', 'id', 'th', 'vn', 'ph', 'kh', 'la', 'mm', 'bn'],
            useFullscreenPopup: false,
        });
    </script>
</body>

</html>
