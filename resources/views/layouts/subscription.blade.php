<!doctype html>
<html lang="en" data-theme="light" class="bg-gray-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SOLO 1 | BERP</title>
    {{-- @laravelTelInputStyles --}}
    {!! phone_input_css() !!}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/load-awesome/1.1.0/ball-beat.min.css"
        integrity="sha512-olw+WytkDbz9clXJtdmaN7AwtFXXHYT/beLBmtRAiIHbVWQ6PV0Y6T82pFISgcjz7INqzqmK3UKdX7cOta+ARg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/png" href="{{ asset('logo_white.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.0/css/all.min.css" integrity="sha512-10/jx2EXwxxWqCLX/hHth/vu2KY3jCF70dCQB8TSgNjbCVAC/8vai53GfMDrO2Emgwccf2pJqxct9ehpzG+MTw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- <link href="{{ global_asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet"> --}}
    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Font Outfit --}}
    {{-- <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet"> --}}
    {{-- Font Inter --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    @stack('styles')
    <style>
        body {
            font-family: "Inter", sans-serif;
            font-optical-sizing: auto;
        }

        .modal {
            transition: opacity 0.25s ease;
        }

        body.modal-active {
            overflow-x: hidden;
            overflow-y: visible !important;
        }

        input[type='number']::-webkit-inner-spin-button,
        input[type='number']::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .iti {
            width: 100%;
            z-index: 2;
        }

        .iti__search-input {
            padding: 8px;
        }


        .iti__selected-dial-code {
            color: #e5e7eb;
            font-size: 0.875rem;
            line-height: 1.25rem;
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

        .swal2-title {
            color: #0B0506;
        }

        .swal2-description {
            color: #888888;
            font-size: 0.875rem;
        }

        .swal2-html-container {
            padding-top: 0px;
        }

        .swal2-subtitle {
            color: #212121;
            font-weight: 500;
            font-size: 1rem;
        }

        .btn-secondary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .swal2-confirm {
            background-color: #1592E9;
            color: #fff;
        }

        #swal2-input {
            text-align: center;
        }

        #captcha-container {
            margin-bottom: 10px;
        }

        .rc-anchor-light {
            background: #1C1C1D !important;
            color: #fff !important;
        }

        #qr-reader {
            border-radius: 8px;
        }

        #html5-qrcode-button-camera-start {
            color: #007bff;
            cursor: pointer;
            display: block;
            margin-top: 12px;
        }

        #html5-qrcode-button-camera-stop {
            color: red;
            cursor: pointer;
            display: block;
            margin-top: 12px;
        }

        #html5-qrcode-anchor-scan-type-change {
            color: white;
            cursor: pointer;
            display: block;
            margin-top: 12px;
        }

        #qr-reader__dashboard_section_csr {
            display: flex !important;
            flex-direction: column;
            align-items: center;
            color: white;
        }

        #html5-qrcode-select-camera {
            background: #007bff;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px
        }

        #html5-qrcode-button-file-selection,
        label[for="html5-qrcode-private-filescan-input"]+div {
            color: #fff
        }

        /*Change text in autofill textbox*/
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-background-clip: text;
            -webkit-text-fill-color: #ffffff;
            transition: background-color 5000s ease-in-out 0s;
            box-shadow: inset 0 0 20px 20px #23232329;
        }
    </style>
</head>

<body style="height: 100vh; " class="min-h-screen bg-gray-100">
    @include('livewire.landing-page.loading')

    <body class="py-4">
        <div class="min-h-screen w-full bg-[#1F2128]">
            <div id="page-container"
                class="fade page-without-sidebar page-header-fixed absolute relative inset-0 mx-auto max-w-lg overflow-hidden rounded-xl bg-[#141414]">

                {{ $slot }}
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
        {{--  <script>
        $(document).ready(function() {
            App.init();
        });
    </script> --}}

        @yield('scripts')
    </body>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    {{-- <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script> --}}
    {{-- @livewireScripts --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    {{-- <script src="https://kit.fontawesome.com/7aa5c720f3.js" crossorigin="anonymous"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>

    @stack('bodyScripts')
    @stack('scripts')
    @stack('js')
    {{-- @laravelTelInputScripts --}}
    {!! phone_input_js() !!}

    <script>
        function logout(btn) {
            btn.disabled = true;
            $.ajax({
                url: '/logout',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    window.location.reload();
                },
                error: function(xhr) {
                    window.location.reload();
                }
            });
        }


        function showLoading() {
            $("#loading").removeAttr('wire:loading');
        }

        function hideLoading() {
            $("#loading").attr('wire:loading', true);
        }
    </script>

</body>

</html>
