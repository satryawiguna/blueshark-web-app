<!doctype html>
<html lang="en" data-theme="light" class="bg-gray-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS | BERP</title>
    {{-- @laravelTelInputStyles --}}
    {{-- {!! phone_input_css() !!} --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/load-awesome/1.1.0/ball-beat.min.css"
        integrity="sha512-olw+WytkDbz9clXJtdmaN7AwtFXXHYT/beLBmtRAiIHbVWQ6PV0Y6T82pFISgcjz7INqzqmK3UKdX7cOta+ARg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- <link href="{{ global_asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet"> --}}
    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Font Outfit --}}
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    @stack('styles')
    <style>
        body {
            font-family: "Outfit", sans-serif;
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

        .custom-number-input input:focus {
            outline: none !important;
        }

        .custom-number-input button:focus {
            outline: none !important;
        }

        .switch-field {
            display: flex;
            margin-bottom: 10px;
            overflow: hidden;
            justify-content: space-between
        }

        .switch-field input {
            position: absolute !important;
            clip: rect(0, 0, 0, 0);
            height: 1px;
            width: 100%;

            border: 0;
            overflow: hidden;
        }

        .switch-field label {
            background-color: #fff;
            color: #000;
            font-size: 14px;
            line-height: 1;
            text-align: center;
            padding: 8px 16px;
            width: 100%;
            /* margin: 0 4px; */
            /* border: 1px solid rgba(0, 0, 0, 0.2); */
            transition: all 0.1s ease-in-out;
        }

        .switch-field label:hover {
            cursor: pointer;
        }

        .switch-field input:checked+label {
            background-color: #00407B;
            color: #fff;
            box-shadow: none;
            border-radius: 30px;
        }

        .switch-field label:first-of-type {
            /* border-radius: 30px 0 0 30px; */
        }

        .switch-field label:last-of-type {
            /* border-radius: 0 30px 30px 0; */
        }

        .datepicker-controls .prev-btn:hover,
        .datepicker-controls .next-btn:hover {
            background-color: #00407B;
            border-radius: 30px;
            aspect-ratio: auto;
        }

        .datepicker-controls .prev-btn:hover svg,
        .datepicker-controls .next-btn:hover svg {
            color: white;
        }

        .datepicker-controls .prev-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;

        }
    </style>
</head>

<body style="height: 100vh; " class="min-h-screen bg-gray-100">
    <div wire:loading>
        <div
            style="display: flex; justify-content:center; align-items:center;background-color:black; opacity:.75; position:fixed; top:0px; left:0px; z-index:999; width:100%;height:100%;">
            <div class="la-ball-beat la-2x">
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>
    </div>
    {{ $slot }}
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    {{-- <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script> --}}
    @livewireScripts
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="https://kit.fontawesome.com/7aa5c720f3.js" crossorigin="anonymous"></script> --}}

    @stack('bodyScripts')
    @stack('scripts')
    @stack('js')
    {{-- @laravelTelInputScripts --}}
    {{-- {!! phone_input_js() !!} --}}

</body>

</html>
