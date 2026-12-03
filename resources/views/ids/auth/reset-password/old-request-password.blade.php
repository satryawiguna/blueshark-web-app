<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<title>Reset Password</title>
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<!-- ================== BEGIN core-css ================== -->
	<link href="{{ asset('assets/css/vendor.min.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/css/google/app.min.css') }}" rel="stylesheet" />
	<!-- ================== END core-css ================== -->
	<link rel="stylesheet" href="{{ asset('assets/plugins/phone/css/intlTelInput.css') }}">
	<style>
		.iti {
			width: 100%;
		}

		.invalid-feedback {
			display: block;
		}
	</style>
</head>
<body class='pace-top'>
	<!-- BEGIN #loader -->
	<div id="loader" class="app-loader">
		<span class="spinner"></span>
	</div>
	<!-- END #loader -->


	<!-- BEGIN #app -->
	<div id="app" class="app">
		<!-- BEGIN register -->
		<div class="register register-with-news-feed">
			<!-- BEGIN news-feed -->
			<div class="news-feed p-5">
                <div class="news-image p-5" style="background: {{ $auth_background_color }};background-image: url({{ asset($auth_background_image) }}); z-index:-1;"></div>

				<div style="position: relative;">
                    <a href="{{ url('/') }}"><img src="{{ asset($logo_path) }}" alt="" width="" style="width: 200px; border-radius: 10px;"><span style="font-size:25px; color:white; position: absolute; bottom:-5px; width: 25px;"></span></a>
				</div>
				<br><br><br><br><br>
				<p style="font-weight: 500; color:#fff; font-size:40px; margin-bottom:-5px;">
                    {{ $forgot_password_title1 }}
				</p>
				<p style="font-weight: 500; color:#fff; font-size:40px;">
                    {{ $forgot_password_title2 }}
				</p>
			</div>
			<!-- END news-feed -->

			<!-- BEGIN register-container -->
			<div class="register-container">
				<!-- BEGIN register-header -->
				<div class="register-header mb-25px h1">
					<div class="mb-1">
                        {{-- Forgot Password --}}
                        Forgot Password
                    </div>
					<small class="d-block fs-15px lh-16">Enter your phone number below. We will send an OTP to reset your password.</small>
				</div>
				<!-- END register-header -->

				<!-- BEGIN register-content -->
				<div class="register-content">
					<form id="forgot-password" action="{{ route('password.get_reset_otp') }}" method="post" class="fs-13px" autocomplete="nope">
						@csrf

						<div class="mb-3">
							<label class="mb-2">Phone Number <span class="text-danger">*</span></label><br>
							<input type="hidden" name="country_code" id="country_code">
							<input type="text" name="phone_no" id="phone_no" value="" class="form-control fs-13px @error('phone_no') @enderror" autocomplete="off"  required/>
							@error('phone_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
						</div>
						<div class="mb-4">
							<button type="submit" class="btn btn-primary d-block w-100 btn-lg h-45px fs-13px" style="background: {{ $auth_color_theme }}; color: {{ $button_color_label }};">Submit</button>
						</div>
						<div class="mb-4 pb-5">
							<a href="{{ route('login') }}">Back to Login Page</a>
						</div>
						<hr class="bg-gray-600 opacity-2" />
						<p class="text-center text-gray-600">
                            Powered by vPlus ID Server (IDS)
						</p>
					</form>
				</div>
				<!-- END register-content -->
			</div>
			<!-- END register-container -->
		</div>
		<!-- END register -->

		<!-- BEGIN scroll-top-btn -->
		<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top" data-toggle="scroll-to-top"><i class="fa fa-angle-up"></i></a>
		<!-- END scroll-top-btn -->
	</div>
	<!-- END #app -->

	<!-- ================== BEGIN core-js ================== -->
	<script src="{{ asset('assets/js/vendor.min.js') }}"></script>
	<script src="{{ asset('assets/js/app.min.js') }}"></script>
	<script src="{{  asset('assets/plugins/phone/js/intlTelInput.js')  }}"></script>
	<script src="{{ asset('echo.js') }}"></script>
    <script src="{{ asset('pusher.js') }}"></script>
	<script src="{{ asset('assets/plugins/sweetalert/dist/sweetalert.min.js') }}"></script>
	<!-- ================== END core-js ================== -->

	<script>

		var phone_no = document.querySelector("#phone_no");
		var iti = intlTelInput(phone_no, {
			// allowDropdown: false,
			// autoHideDialCode: false,
			// autoPlaceholder: "off",
			// dropdownContainer: document.body,
			// excludeCountries: ["us"],
			formatOnDisplay: true,
			geoIpLookup: function(callback) {
				$.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
			    	var countryCode = (resp && resp.country) ? resp.country : "my";
			    	callback(countryCode);

					setTimeout(function() {
						@if(old('phone_no'))
							$("#phone_no").val("{{ old('phone_no') }}")
						@endif
					}, 500);


			  	});


			},
			hiddenInput: "full_number",
			initialCountry: "auto",
			// localizedCountries: { 'de': 'Deutschland' },
			// nationalMode: false,
			// onlyCountries: ['us', 'gb', 'ch', 'ca', 'do'],
			// placeholderNumberType: "MOBILE",
			preferredCountries: ['my', 'sg' , 'ph' , 'id', 'th' , 'bn'],
			separateDialCode: true,
			utilsScript: "{{ asset('assets/plugins/phone/js/utils.js') }}",
		});

		$('#forgot-password').submit(function(e){

			//prevent default
			e.preventDefault();

			//do something here
			var isValid = iti.isValidNumber();
			var countryData = iti.getSelectedCountryData();

			// if(!isValid)
			// {
			// 	swal("Whoops!", "You entered invalid phone number. Please check before submit.", "warning");
			// 	return false;
			// }

			$("#country_code").val(countryData['dialCode']);


			//continue submitting
			e.currentTarget.submit();

		});


	</script>

</body>
</html>


