<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />

	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
	<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{  env('APP_NAME') }}</title>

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

            #logInQR{
            display: none;
        }

        @media only screen and (max-width: 500px) {
            #logInQR {
                float: left;
                display: block;
            }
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
                <p style="font-weight: 500; color:#fff; font-size:32px; margin-bottom:-5px;">
                    {{ $auth_title1 }}
                </p>
                <p style="font-weight: 500; color:#fff; font-size:32px;">
                    {{ $auth_title2 }}
                </p>
                <p style="color: #fff;">{{ $auth_subtitle }}</p>
                    <img src="{{ $qr_code_img }}" style="width: 20%; border-radius: 10px; padding: 10pt; background: white;" />
			</div>
			<!-- END news-feed -->

			<!-- BEGIN register-container -->
			<div class="register-container">
				<!-- BEGIN register-header -->
				<div class="register-header mb-25px h1">
					<div class="mb-1">Login</div>
                    <small class="d-block fs-15px lh-16">Login to your IDS Account</small>
				</div>
				<!-- END register-header -->

				@if (session()->has('message'))
						<div class="alert alert-danger" role="alert" style="font-size: 12px">
								{{ session('message') }}
						</div>
				@endif

				<!-- BEGIN register-content -->
				<div class="register-content">
					<form id="login" action="{{ route('login') }}" method="post" class="fs-13px" autocomplete="nope">
						@csrf

						<div class="mb-3">
							<label class="mb-2">Phone Number <span class="text-danger">*</span></label><br>
							<input type="hidden" name="country_code" id="country_code">
							<input type="text" name="username" id="username" value="" class="form-control fs-13px @error('username') @enderror" autocomplete="off"  required/>
							@error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
						</div>
						<div class="mb-5">
							<label class="mb-2">Password <span class="text-danger">*</span></label>
							<div class="input-group" id="show_hide_password">
								<input type="password" name="password" class="form-control fs-13px @error('password') is-invalid @enderror" placeholder="Password" required/>
								<div class="input-group-text">
									<a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
							  	</div>
						  	</div>
							<a href="{{ route('password.request') }}" class="float-end mt-2" style="font-size: 10pt">Forgot Password</a>
							@error('password')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>
						<div class="mb-4">
							<button type="submit" class="btn d-block w-100 btn-lg h-45px fs-13px" style="background: {{ $auth_color_theme }}; color: {{ $button_color_label }};">Login</button>
						</div>


                        <div class="mb-4" id="logInQR">
                        </div>



						<div class="mb-4 pb-5">
							Don't have account?<a href="{{ route('register') }}"> Register Now</a>
						</div>
						<hr class="bg-gray-600 opacity-2" />
						<p class="text-center text-gray-600">
							{{-- Copyright &copy; 2023 vKad. All rights reserved. --}}
                            Powered by vPlus ID Server (IDS)
						</p>
					</form>
				</div>
				<!-- END register-content -->
			</div>
			<!-- END register-container -->
		</div>
		<div style="position: absolute; bottom: 0; padding-left: 10px; padding-bottom: 10px;">
			@if(function_exists('shell_exec'))
				Build: {{ shell_exec('git describe --always --tags') }}
			@endif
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

		var username = document.querySelector("#username");
		var iti = intlTelInput(username, {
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
						@if(old('username'))
							$("#username").val("{{ old('username') }}")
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
			utilsScript: "assets/plugins/phone/js/utils.js",
		});

		$('#login').submit(function(e){

			//prevent default
			e.preventDefault();

			//do something here
			var isValid = iti.isValidNumber();
			var countryData = iti.getSelectedCountryData();

			// if(!isValid)
			// {
			// 	swal("Whoops!", "You entered invalid phone number. Please check before login in.", "warning");
			// 	return false;
			// }

			$("#country_code").val(countryData['dialCode']);


			//continue submitting
			e.currentTarget.submit();

		});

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

		@if(isset($_GET['request-new-password']) && $_GET['request-new-password'] == 'success')
			swal("Success!", "Password successfully changed. Please login with your new password", "success");
		@endif


	</script>
	<script>
        var t;
        $(document).ready(function() {
            // Use websocket
            test_echo = new Echo({
                broadcaster: "pusher",
                key: "{{ env('PUSHER_APP_KEY') }}",
                cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
                encrypted: true,
                wsHost: "{{ env('PUSHER_APP_HOST') }}",
                wssPort: "{{ env('PUSHER_APP_PORT') }}",
                app_id: "{{ env('PUSHER_APP_ID') }}",
            });
            test_echo
                .listen("QrLogin", (e) => {
                    console.log("New Message");
                    console.log(e.message);
                    let message = e.message;
                    if (message == "login_success") {
                        get_result();
                    }
                });
        });

        function get_result() {
            console.log("Checking result");
            $.ajax({
                dataType: "json",
                url: "ids/qr_login_status",
                data: {
                    // session_id: "{{ isset($generate_qr_login['data']) ? $generate_qr_login['data']['id'] : '' }}",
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

