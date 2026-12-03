<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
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
					<div class="mb-1">Register</div>
					<small class="d-block fs-15px lh-16">Register a new account. It’s free.</small>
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
					<form class="fs-13px">
						@csrf
						<div class="mb-3">
							<label class="mb-2">Fullname <span class="text-danger">*</span></label>
							<input type="text" name="name" class="form-control fs-13px @error('name') is-invalid @enderror" placeholder="Fullname" required/ value="{{ old('name') }}">
							@error('name')
								<div class="invalid-feedback"{{ $message }}</div>
							@enderror
						</div>
						{{-- <div class="mb-3">
							<label class="mb-2">Email <span class="text-danger">*</span></label>
							<input type="email" name="email" class="form-control fs-13px @error('email') is-invalid @enderror" placeholder="Email" required/>
							@error('email')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div> --}}

						<div class="mb-3">
							<label class="mb-2">Phone Number <span class="text-danger">*</span></label><br>
							<input type="hidden" name="country_code" id="country_code">
							<input type="text" name="phone_no" id="phone_no" value="" class="form-control fs-13px @error('phone_no') @enderror" autocomplete="off"  required/>
							@error('phone_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
						</div>
						<div class="mb-4">
							<label class="mb-2">Password <span class="text-danger">*</span></label>
							<div class="input-group" id="show_hide_password">
								<input type="password" name="password" class="form-control fs-13px @error('password') is-invalid @enderror" placeholder="Password" required/>
								<div class="input-group-text">
									<a href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
							  	</div>
						  	</div>
							@error('password')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>
						<div class="form-check mb-4">
							<input class="form-check-input" type="checkbox" value="" id="agreementCheckbox" required/>
							<label class="form-check-label" for="agreementCheckbox">
								By clicking Register, you agree to our <a href="{{ url('/tnc') }}">Terms & Conditions</a> that you have read our <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.
							</label>
						</div>
						<div class="mb-4">
							<button type="submit" class="btn btn-primary d-block w-100 btn-lg h-45px fs-13px" onclick="register()" style="background: {{ $auth_color_theme }}; color: {{ $button_color_label }};">Register</button>
						</div>
						<div class="mb-4 pb-5">
							Already have account? Click <a href="{{ route('login') }}">here</a> to login.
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
	<script src="{{ asset('assets/plugins/sweetalert/dist/sweetalert.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="{{ asset('assets/plugins/phone/js/intlTelInput.js')  }}"></script>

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
			utilsScript: "assets/plugins/phone/js/utils.js",
		});

		$('#register').submit(function(e){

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

        let register = () => {
            event.preventDefault();
            let url = "{{ route('register') }}";
            let data = $("form :input")
                .filter(function(index, element) {
                    return $(element).val() != '';
                }).serializeArray();

			var countryData = iti.getSelectedCountryData();
			$("#country_code").val(countryData['dialCode']);

            data.push({
                name: '_token',
                value: '{{ csrf_token() }}'
            });

            data.push({
                name: 'password_confirmation',
                value: $('input[name=password]').val()
            });

            data.push({
                name: 'display_name',
                value: $('input[name=name]').val()
            });

            data.push({
                name: 'country_code',
                value: "+" + $('input[name=country_code]').val()
            });

            Swal.fire({
                title: 'Registering...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
                didOpen: () => {
                    Swal.showLoading();
                    $.ajax({
                            url: url,
                            method: "POST",
                            data: data,
                            dataType: 'json'
                        })
                        .done(function(response) {
                            if (response.code == 200) {
                                let message = response.data.message;
																location.href = "{{ route('showRegistrationOtpForm') }}"
                                // verifyOtp(data, message);
                            }
                        }).fail(function(data) {
                            let response = data.responseJSON;
                            if (response.message) {
                                let messages = response.message.split("\n");

                                let ul = $('<ul style="text-align: left">');

                                messages.forEach(function(val) {
                                    $('<li style="padding-top: 10px">').text(val).appendTo(ul);
                                })

                                Swal.fire({
                                    html: ul,
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    allowEnterKey: false
                                })
                            }
                        });
                }
            });
        }

        let verifyOtp = (data, message) => {
            let postData = data;

            Swal.fire({
                title: 'Please enter your OTP',
                text: message,
                input: 'text',
                showCancelButton: false,
                // confirmButtonText: "",
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
                inputValidator: (value) => {
                    if (!/^\d+$/.test(value) || value.length != 6) {
                        return 'OTP should only contain 6 numeric digits.'
                    }
                }
            }).then(result => {
                let r = "{{ route('register.verify_otp') }}";

                postData.push({
                    name: 'otp',
                    value: result.value
                });

                Swal.fire({
                    title: 'Verifying OTP...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    didOpen: () => {
                        Swal.showLoading();

                        $.ajax({
                                url: r,
                                method: "POST",
                                data: postData,
                                dataType: 'json'
                            })
                            .done(function(response) {
                                let message = response.data.message;
                                Swal.fire({
                                    text: message,
                                    icon: 'success',
                                    showCancelButton: false,
                                    confirmButtonText: "Go to Login",
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    allowEnterKey: false
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        location.href = "{{ route('login') }}"
                                    }
                                });
                            }).fail(function(failData) {
                                let message = failData.responseJSON.message;
                                verifyOtp(data, message);
                            })
                    }
                });
            })
        }
	</script>
</body>
</html>
