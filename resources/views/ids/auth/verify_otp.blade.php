@extends('ids.auth.layouts.app')

@section('content')
    <div class="row my-5">
        <div class="col-10 col-md-6 offset-1 offset-md-3">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 text-center px-2 p-4">
                            <div class="row">
                                <div class="col-12">
                                    <img id="logo" src="{{ asset('img/logo.png') }}">
                                </div>
                            </div>
                            <form class="row mt-5">
                                <div class="col-12">
                                    <h5 id="welcome" class="text-grey">OTP Verification</h5>
                                </div>

                                <div class="offset-1 col-10 col-md-10 mb-3">
                                    <div class="alert {{ $code == 200 ? 'alert-success' : 'alert-danger' }}">
                                        {{ $code == 200 ? $data['message'] : $message }}
                                    </div>
                                </div>
                                <div class="offset-1 col-10 col-md-10 mb-3">
                                    <span class="input-icon">
                                        <i class="fa fa-phone"></i>
                                    </span>
                                    <input type="hidden" name="phone_no" value="{{ $data['phone_no'] ?? '' }}" required>
                                    <input type="text" class="form-control" placeholder="OTP*" name="otp" required>
                                </div>
                            </form>
                            <div class="row">
                                <div class="offset-2 offset-md-3 col-8 col-md-6 mb-3">
                                    <button id="request-otp-btn" class="form-control" onclick="verify()">Verify</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            @if ($code !== 200)
                Swal.fire({
                    text: "{{ $message }}",
                    icon: 'danger',
                    showCancelButton: false,
                    confirmButtonText: "Back to Login",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.href = "{{ route('login') }}"
                    }
                })
            @endif
        });

        $('form input').keydown(function(e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                return false;
            }
        });

        let verify = () => {
            event.preventDefault();
            let url = "{{ route('register.verify_otp') }}";
            let data = $("form :input")
                .filter(function(index, element) {
                    return $(element).val() != '';
                }).serializeArray();

            data.push({
                name: '_token',
                value: '{{ csrf_token() }}'
            });

            Swal.fire({
                title: 'Verifying...',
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
                                })
                            } else {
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
    </script>
@endpush
