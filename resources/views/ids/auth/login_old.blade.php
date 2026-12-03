</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{  env('APP_NAME') }} | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css">
	<style>
		.iti {
			width: 100%;
			z-index: 9999;
		}

		.iti__search-input {
			padding: 8px;
		}
	</style>
</head>
<body class="h-screen bg-gray-100">


    <div class="flex h-full flex-col lg:flex-row">
        <!-- Left side with QR code and background -->
		<div class="lg:w-1/2 bg-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] flex flex-col justify-center items-center p-8 space-y-6">
			<!-- Titles and QR code -->
			@if(config('ids-login.ids_auth_page.auth_title1'))
				<h1 class="text-4xl font-bold text-white">
					{{ config('ids-login.ids_auth_page.auth_title1') }}
				</h1>
			@endif
			@if(config('ids-login.ids_auth_page.auth_title2'))
				<h2 class="text-2xl font-bold text-white">
					{{ config('ids-login.ids_auth_page.auth_title2') }}
				</h2>
			@endif
			@if(config('ids-login.ids_auth_page.auth_subtitle'))
				<p class="text-white">
					{{ config('ids-login.ids_auth_page.auth_subtitle') }}
				</p>
			@endif
			<img src="{{ $qr_code_img }}" style="max-width: 230px;" alt="QR Code" class="rounded-lg shadow-lg border-[16px] border-white">
		</div>

        <!-- Right side with login form -->
        <div class="lg:w-1/2 flex justify-center items-center p-8">
			<div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
				<h1 class="text-center text-2xl font-bold text-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] mb-1">
					Login
				</h1>
				<p class="text-center mb-6 mt-4">
					Login by QR code with 1Cube App or enter credentials below
				</p>
		
				<!-- Toggle Switch -->
				<!-- Toggle Switch -->


				<div class="flex justify-center items-center mb-6">
				    <label class="flex border border-gray-200 rounded-lg overflow-hidden cursor-pointer relative">
				        <!-- Peer input -->
				        <input id="toggleEmailPhone" type="checkbox" class="sr-only peer" onchange="toggleInput()"/>

						<div class="px-4 py-2 text-sm font-medium transition-colors duration-200 bg-gray-200 text-gray-700 peer-checked:bg-white peer-checked:text-gray-500">
							Phone Number
						</div>

				        <div class="px-4 py-2 text-sm font-medium transition-colors duration-200 bg-white text-gray-500 peer-checked:bg-gray-200 peer-checked:text-gray-700">
							Email
				        </div>
						
				    </label>
				</div>
				
				  
				
				
				<!-- End Toggle Switch -->
		
				<form action="{{ route('login') }}" method="POST" autocomplete="nope">
					@csrf
					@if (session('message'))
						<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
							<strong class="font-bold">Error!</strong>
							<span class="block sm:inline">{{ session('message') }}</span>
						</div>
					@endif
					@if(isset($_GET['register']) && $_GET['register'] == 'false')
						<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
							<strong class="font-bold">Whoops!</strong>
							<span class="block sm:inline">Your phone number already registered. Please login with your phone number.</span>
						</div>
					@endif
					<!-- Email Input -->
					<div id="emailField" class="max-w-sm mb-4 hidden">
						<label for="email" class="block text-sm font-bold mb-2">Email</label>
						<input type="email" id="email" name="email"
							class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] disabled:opacity-50 disabled:pointer-events-none"
							placeholder="name@email.com">
						@error('email')
							<p class="text-red-500 text-xs mt-2">{{ $message }}</p>
						@enderror
					</div>

					@php
						if(isset($_GET['phone_no'])){
							$phone_no = $_GET['phone_no'];
						}else{
							$phone_no = '';
						}
					@endphp
		
					<!-- Phone Input -->
					<div id="phoneField" class="max-w-sm mb-4 ">
						<label for="phone_no" class="block text-sm font-bold mb-2">Phone Number</label>
						<input type="tel" id="phone_no" name="phone_no" value="{{ old('phone_no') ?? $phone_no }}" required
							class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] disabled:opacity-50 disabled:pointer-events-none">
						@error('phone_no')
							<p class="text-red-500 text-xs mt-2">{{ $message }}</p>
						@enderror
					</div>
		
					<!-- Form Group -->
					<div class="max-w-sm mb-4">
						<div class="flex justify-between items-center mb-2">
							<label class="block text-sm font-bold">Password</label>
							<a href="{{ route('password.request') }}" class="text-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] text-sm">Forgot Password?</a>
						</div>
						<div class="relative">
							<input id="hs-toggle-password" type="password" required name="password"
								class="py-3 ps-4 pe-10 block w-full border border-gray-300 rounded-lg text-sm focus:border-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] disabled:opacity-50 disabled:pointer-events-none"
								placeholder="Enter password">
							<button type="button" data-hs-toggle-password='{
								"target": "#hs-toggle-password"
								}'
								class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-none focus:text-blue-600">
								<svg class="shrink-0 size-3.5" width="24" height="24" viewBox="0 0 24 24" fill="none"
									stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
									<path class="hs-password-active:hidden"
										d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68">
									</path>
									<path class="hs-password-active:hidden"
										d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
									<line class="hs-password-active:hidden" x1="2" x2="22" y1="2" y2="22"></line>
									<path class="hidden hs-password-active:block"
										d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
									<circle class="hidden hs-password-active:block" cx="12" cy="12" r="3"></circle>
								</svg>
							</button>
						</div>
						@error('password')
							<p class="text-red-500 text-xs mt-2">{{ $message }}</p>
						@enderror
					</div>
					<!-- End Form Group -->
		
					<div class="mb-4">
						<button type="submit"
							class="w-full bg-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] text-white p-3 rounded-md hover:bg-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:outline-none focus:ring-2 focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}]">
							Login
						</button>
					</div>
		
					<div class="text-center">
						<a href="{{ route('register') }}" class="text-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] text-sm">Don't have an account? Register here</a>
					</div>
				</form>
			</div>
		</div>
    </div>

    <!-- Footer -->
    <div class="absolute bottom-4 left-4 text-sm text-white">
		Powered by IDS
    </div>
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

        var channel = pusher.subscribe('{{  $response['data']['socket_channel'] }}');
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
</body>
</html>
