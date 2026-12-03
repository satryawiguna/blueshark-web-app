</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{  env('APP_NAME') }} | Login</title>
	<meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
	
	<style>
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
		</div>

        <!-- Right side with login form -->
        <div class="lg:w-1/2 flex justify-center items-center p-8">
			<div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
				<h1 class="text-center text-2xl font-bold text-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] mb-1">
					Register
				</h1>
				<p class="text-center mb-6 mt-4">
					Register a new account. It’s free.
				</p>
		
				<form id="register" method="POST" autocomplete="nope">
					@if (session('message'))
						<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
							<strong class="font-bold">Error!</strong>
							<span class="block sm:inline">{{ session('message') }}</span>
						</div>
					@endif
					<!-- Fullname Input -->
					<div id="emailField" class="max-w-sm mb-4">
						<label for="fullname" class="block text-sm font-bold mb-2">Fullname</label>
						<input type="text" id="fullname" name="fullname"
							class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] disabled:opacity-50 disabled:pointer-events-none"
							placeholder="John Doe">
					</div>
		
					<!-- Phone Input -->
					<div id="phoneField" class="max-w-sm mb-4 ">
						<label for="phone_no" class="block text-sm font-bold mb-2">Phone Number</label>
						<input type="tel" id="phone_no" name="phone_no" value="{{ old('phone_no') }}" required
							class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] disabled:opacity-50 disabled:pointer-events-none">
					</div>
		
					<!-- Form Group -->
					<div class="max-w-sm mb-4">
						<div class="flex justify-between items-center mb-2">
							<label class="block text-sm font-bold">Password</label>
						</div>
						<div class="relative">
							<input id="hs-toggle-password" type="password" required name="password"
								class="py-3 ps-4 pe-10 block w-full border border-gray-300 rounded-lg text-sm focus:border-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] disabled:opacity-50 disabled:pointer-events-none"
								placeholder="Enter password" >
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
					</div>

					<div id="captcha-container" class="g-recaptcha" data-sitekey="6Les17UqAAAAAIS7mJxZH1_FM7JK6_xMOd0gMZnW"></div>
					<!-- End Form Group -->
					
					<div class="mb-4">
						<button type="submit"
							class="w-full bg-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] text-white p-3 rounded-md hover:bg-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:outline-none focus:ring-2 focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}]">
							Register
						</button>
					</div>
		
					<div class="text-center">
						<a href="{{ route('login') }}" class="text-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] text-sm">Already have account? Click here to login.</a>
					</div>
				</form>
			</div>
		</div>
    </div>

    <!-- Footer -->
    <div class="absolute bottom-4 left-4 text-sm text-gray-600">
        <p>Powered by IDS</p>
    </div>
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

		$(document).ready(function () {
			let otpTimer = null;
			let attemptCount = 0; // Counter to track the number of OTP attempts

			// Initially hide CAPTCHA
			$('#captcha-container').hide();

			// Listen for country code changes
			$("#phone_no").on("countrychange", function () {
				const countryCode = iti.getSelectedCountryData().dialCode;

				// Show or hide CAPTCHA based on the selected country code
				if (countryCode === "60") {
					$('#captcha-container').hide(); // Hide CAPTCHA for Malaysia
				} else {
					$('#captcha-container').show(); // Show CAPTCHA for other countries
				}
			});

			$('#register').submit(function (e) {
				e.preventDefault();

				// Check if phone number is valid
				const isValid = iti.isValidNumber();

				if (!isValid) {
					Swal.fire("Whoops!", "The phone number you entered is invalid. Please verify it before submitting.", "warning");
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

				checkUserExists(iti.getNumber()).catch((error) => {
					console.log("User does not exist or error occurred:", error);
					
					let captchaToken = '';
					if ($('#captcha-container').is(":visible"))
					{
						let captchaResponse = grecaptcha.getResponse();

						if (!captchaResponse) {
							Swal.fire("Error!", "Please complete the reCAPTCHA verification.", "error");
							return false;
						}

						verifyCaptchaToken(captchaResponse, function (isTokenValid) {
							if (isTokenValid) 
							{
								showOtpMethod();
							} 
							else 
							{
								Swal.fire("Error!", "reCAPTCHA verification failed. Please try again.", "error");
							}
						});
					}
					else 
					{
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
			                window.location.href = "{{ route('login') }}?phone_no=" + $('#phone_no').val() + "&register=false";

			                return false;
			            },
			            error: function(xhr, status, error) {
			                console.log("Error: ", xhr.responseText);
			                reject(xhr.responseText);
			            },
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
					attemptCount >= 2
						? `
					<button id="call" class="btn btn-primary" data-method="call">
						<i class="fas fa-phone-alt"></i> Call
					</button>
				`
						: '';

				Swal.fire({
					title: 'OTP Method',
					html: `
						<p>Choose the method you want to receive the OTP sent to `+iti.getNumber()+`.</p>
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
				$(document).on('click', '#sms, #whatsapp, #call', function () {

					Swal.showLoading();
					$('#otp-btns').hide();

					attemptCount++; // Increment attempt count on each selection

					const method = $(this).data('method');

					const phone_no = iti.getNumber();

					// Prepare data object
					const data = {
						phone_no: $('#phone_no').val(),
						country_code: '+'+iti.getSelectedCountryData().dialCode,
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
						success: function (response) {
							
							Swal.hideLoading();
							$('#otp-btns').show();

							console.log(response);
							showOtpInput(method);
						},
						error: function (xhr, status, error) {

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
					footer: '<button id="request-new-otp" class="btn btn-secondary" disabled>Request New OTP (3:00)</button>',
					preConfirm: (otp) => {

						Swal.showLoading(); 
						// Simulate OTP verification
						$.ajax({
							url: "{{ config('ids-login.host') }}/api/register/verify_otp",
							type: "POST",
							headers: {
								'Authorization': 'Bearer {{ $bearer_token }}',
								'Content-Type': 'application/json',
								'Accept': 'application/json'
							},
							data: JSON.stringify({
							    otp,
								phone_no: $('#phone_no').val(),
								country_code: '+'+iti.getSelectedCountryData().dialCode,
								display_name: $('#fullname').val(),
								name: $('#fullname').val(),
								password: $('#hs-toggle-password').val(),
								password_confirmation: $('#hs-toggle-password').val(),
							}),
							success: function (response) {
								console.log(response);
								Swal.fire('Verified!', 'Your OTP has been verified and registration is success.', 'success').then(() => {
									window.location.href = "{{ route('login') }}";
								});
							},
							error: function (xhr, status, error) {
								console.log(xhr.responseText);

								Swal.fire({
									title: 'Error!',
									text: xhr.responseJSON.message,
									icon: 'error',
									confirmButtonText: 'OK'
								}).then(() => {
									showOtpInput(method);
								});
							}
						});
					},
					allowOutsideClick: false,
					allowEscapeKey: false,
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
				$(document).on('click', '#request-new-otp', function () {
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
