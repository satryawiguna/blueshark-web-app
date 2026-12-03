
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<title>vKad App | Register</title>
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />

	<!-- ================== BEGIN core-css ================== -->
	<link href="{{ asset('assets/css/vendor.min.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/css/google/app.min.css') }}" rel="stylesheet" />
	<!-- ================== END core-css ================== -->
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
						{{ $auth_title1 }}
				</p>
				<p style="font-weight: 500; color:#fff; font-size:40px;">
						{{ $auth_title2 }}
				</p>
				<p style="color: #fff;">{{ $auth_subtitle }}</p>
			</div>
			<!-- END news-feed -->

			<!-- BEGIN register-container -->
			<div class="register-container">
				<!-- BEGIN register-header -->
				<div class="register-header mb-25px h1">
					<div class="mb-1">
						Register
                    </div>
					<small class="d-block fs-15px lh-16">
                        {{-- An OTP has been send to your phone no end with {{ '******' . substr( session('phone_no'), - 4) }} . --}}
                        {{trans('auth.submit_otp_sent_to',['phone'=>'******' . substr( session('phone_no'), - 4)])}}
                    </small>
				</div>
				<!-- END register-header -->

				<!-- BEGIN register-content -->
				<div class="register-content">
					<form action="{{ route('register.verify_otp') }}" method="post" class="fs-13px">
						@csrf
						<div class="mb-3">
							<input type="text" name="otp" id="otp" class="form-control fs-13px @error('otp') is-invalid @enderror" placeholder="OTP" required/>
							@error('otp')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>
						<div class="mb-4 d-flex justify-content-between">
							<div class="w-100">
								<span id="timer">
									Did not receive OTP? Please wait <span id="time">30</span> Seconds to resend OTP.
								</span>
							</div>
						</div>
						<input type="hidden" name="name" value="{{ session('name') }}">
						<input type="hidden" name="email" value="{{ session('email') }}">
						<input type="hidden" name="phone_no" value="{{ session('phone_no') }}">
						<input type="hidden" name="country_code" value="{{ session('country_code') }}">
						<input type="hidden" name="password" value="{{ session('password') }}">
						<div class="mb-4">
							<button type="submit" class="btn btn-primary d-block w-100 btn-lg h-45px fs-13px" style="background: {{ $auth_color_theme }}; color: {{ $button_color_label }};">
								Submit OTP
							</button>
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
	<!-- ================== END core-js ================== -->

	<script>
		var otp = document.querySelector('#otp');

		otp.addEventListener('input', restrictNumber);
			function restrictNumber (e) {
			var newValue = this.value.replace(new RegExp(/[^\d]/,'ig'), "");
			this.value = newValue;
		}

		var counter = 30;
		var interval = setInterval(function() {
			counter--;
			// Display 'counter' wherever you want to display it.
			if (counter <= 0) {
					clearInterval(interval);
					@if(session('register_twilio_request') == 1)
							$('#timer').html("<div class='d-grid gap-2'> <a class='btn btn-success w-100' href='{{ route('register.resendotp') }}?twilio=whatsapp'>Resend OTP Through Whatapp</a> <a class='btn btn-info w-100' href='{{ route('register.resendotp') }}?twilio=voice_call'>Resend OTP Through Phone Call</a> </div>");
					@else
							$('#timer').html("<a href='{{ route('register.resendotp') }}'>Resend OTP</a>");
					@endif

					return;
			}else{
				$('#time').text(counter);
			console.log("Timer --> " + counter);
			}
		}, 1000);
	</script>
</body>
</html>

