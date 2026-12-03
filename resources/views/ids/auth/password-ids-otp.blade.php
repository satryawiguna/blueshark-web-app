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
                        {{-- Reset Password --}}
                        {{trans('auth.reset_password')}}
                    </div>
					<small class="d-block fs-15px lh-16">
                        {{trans('auth.otp_sent_to',['reset_phone_no'=>session('reset_phone_no')])}}
                        {{-- An OTP has been sent to {{ session('reset_phone_no') }} --}}
                    </small>
				</div>
				<!-- END register-header -->

				<!-- BEGIN register-content -->
				<div class="register-content">
					@if (\Session::has('message'))
						<div class="alert alert-warning alert-dismissible fade show">
							{!! \Session::get('message') !!}
							<button type="button" class="btn-close" data-bs-dismiss="alert"></span>
						</div>
					@endif
					<form id="register" action="{{ route('password.ids.otp_page') }}" method="post" class="fs-13px">
						@csrf
						<div class="mb-3">
							<label class="mb-2">OTP <span class="text-danger">*</span></label>
                            <input type="hidden" name="phone_no" value="{{ session('reset_phone_no') }}">
							<input type="number" name="otp" class="form-control fs-13px @error('otp') is-invalid @enderror" placeholder="OTP" required/ value="{{ old('otp') }}">
							@error('otp')
								<div class="invalid-feedback"{{ $message }}</div>
							@enderror
						</div>
						<div class="mb-4">
							<label class="mb-2">
                                {!!trans('auth.new_password')!!}
                                {{-- New Password <span class="text-danger">*</span> --}}
                            </label>
							<div class="input-group" id="show_hide_password">
								<input type="password" name="password" class="form-control fs-13px @error('password') is-invalid @enderror" placeholder="New Password" required/>
								<div class="input-group-text">
									<a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
							  	</div>
						  	</div>
							@error('password')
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
						<div class="mb-4">
							<button type="submit" class="btn btn-primary d-block w-100 btn-lg h-45px fs-13px">
                                {{-- Change Password --}}
                                {{trans('auth.change_password')}}
                            </button>
						</div>
						<div class="mb-4 pb-5">
							<a href="{{ route('login') }}">
                                {{-- Back To Login Page --}}
                                {{trans('auth.back_to_login')}}
                            </a>
						</div>
						<hr class="bg-gray-600 opacity-2" />
						<p class="text-center text-gray-600">
							{{-- &copy; vKad App All Right Reserved 2022 --}}
                            &copy; {{trans('auth.register_footer')}}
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
	<script src="{{ asset('assets/plugins/sweetalert/dist/sweetalert.min.js') }}"></script>
	<script src="{{ asset('assets/plugins/phone/js/intlTelInput.js')  }}"></script>

	<script>
		$("#show_hide_password a").on('click', function(event) {
			event.preventDefault();
			if($('#show_hide_password input').attr("type") == "text"){
				$('#show_hide_password input').attr('type', 'password');
				$('#show_hide_password i').addClass( "fa-eye-slash" );
				$('#show_hide_password i').removeClass( "fa-eye" );
			}else if($('#show_hide_password input').attr("type") == "password"){
				$('#show_hide_password input').attr('type', 'text');
				$('#show_hide_password i').removeClass( "fa-eye-slash" );
				$('#show_hide_password i').addClass( "fa-eye" );
			}
		});

		var counter = 30;
		var interval = setInterval(function() {
			counter--;
			// Display 'counter' wherever you want to display it.
			if (counter <= 0) {
					clearInterval(interval);
					@if (\Session::has('twilio_request'))
						$('#timer').html("<div class='d-grid gap-2'> <a class='btn btn-success w-100' href='{{ route('password.ids.resendotp') }}?twilio=whatsapp'>Resend OTP Through Whatapp</a> <a class='btn btn-info w-100' href='{{ route('password.ids.resendotp') }}?twilio=voice_call'>Resend OTP Through Phone Call</a> </div>");  
					@else
						$('#timer').html("<a href='{{ route('password.ids.resendotp') }}'>Resend OTP</a>");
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

