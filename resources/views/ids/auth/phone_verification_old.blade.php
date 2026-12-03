</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{  env('APP_NAME') }} | Login</title>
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
					Phone No Not Verified
				</h1>
				<p class="text-center mb-6 mt-4">
					In order to continue login to this website, you need to verify your phone number. Please click button below to receive an OTP.
				</p>
		
				<form id="verify-phone-no" method="POST" autocomplete="nope">
					@if (session('message'))
						<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
							<strong class="font-bold">Error!</strong>
							<span class="block sm:inline">{{ session('message') }}</span>
						</div>
					@endif
		
					<!-- Phone Input -->
					<div id="phoneField" class="max-w-sm mb-4 ">
						<label for="phone_no" class="block text-sm font-bold mb-2">Phone Number</label>
						<input type="tel" id="phone_no" name="phone_no" value="{{ $phone_no }}" required
							class="py-3 px-4 block w-full border border-gray-200 rounded-lg text-sm focus:border-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] disabled:opacity-50 disabled:pointer-events-none">
					</div>
		
					<div class="mb-4">
						<button type="submit"
							class="w-full bg-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] text-white p-3 rounded-md hover:bg-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] focus:outline-none focus:ring-2 focus:ring-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}]">
							Request OTP
						</button>
					</div>
		
					<div class="text-center">
						<a href="{{ route('login') }}" class="text-[{{ config('ids-login.ids_auth_page.auth_color_theme') }}] text-sm">Back to login page.</a>
					</div>
				</form>
			</div>
		</div>
    </div>

    <!-- Footer -->
    <div class="absolute bottom-4 left-4 text-sm text-gray-300">
        <p>Powered by IDS</p>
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

			$('#verify-phone-no').submit(function (e) {
				e.preventDefault();

				// Check if phone number is valid
				const isValid = iti.isValidNumber();

				if (!isValid) {
					Swal.fire("Whoops!", "The phone number you entered is invalid. Please verify it before submitting.", "warning");
					return false;
				}

				// SweetAlert for OTP method selection
				showOtpMethod();
			});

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
						<div style="display: flex; gap: 10px; justify-content: center;">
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
						data.is_call = true;
					}

					// Call IDS using AJAX
					$.ajax({
						url: "{{ config('ids-login.host') }}/api/verify/phone_no/request_otp",
						type: "POST",
						headers: {
							'Authorization': 'Bearer {{ $bearer_token }}',
							'Content-Type': 'application/json',
							'Accept': 'application/json'
						},
						data: JSON.stringify(data),
						success: function (response) {
							console.log(response);
							showOtpInput(method);
						},
						error: function (xhr, status, error) {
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
					`,
					showCancelButton: false,
					confirmButtonText: 'Verify',
					showLoaderOnConfirm: true,
					footer: '<button id="request-new-otp" class="btn btn-secondary" disabled>Request New OTP (0:30)</button>',
					preConfirm: () => {
						const otp = document.getElementById('otp').value;

						Swal.showLoading(); // Show loading spinner

						// Call IDS using AJAX
						$.ajax({
							url: "{{ config('ids-login.host') }}/api/verify/phone_no/confirm",
							type: "PUT",
							headers: {
								'Authorization': 'Bearer {{ $bearer_token }}',
								'Content-Type': 'application/json',
								'Accept': 'application/json'
							},
							data: JSON.stringify({ otp, phone_no: iti.getNumber() }),
							success: function (response) {
								console.log(response);
								Swal.fire('Verified!', 'Your phone number has been verified.', 'success').then(() => {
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
