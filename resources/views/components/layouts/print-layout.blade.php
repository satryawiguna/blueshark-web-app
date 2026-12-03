@livewireScripts
@livewireStyles

<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $lang->data['print_invoice'] ?? 'Print Invoice' }}</title>
    <link href="https://fonts.googleapis.com/css?family=Calibri:400,700,400italic,700italic">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap"
        rel="stylesheet">
    {{-- <script src="{{ global_asset('assets/vendors/font-awesome/css/font-awesome.css') }}" crossorigin="anonymous"></script>
    <script src="{{ global_asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}" crossorigin="anonymous">
    </script>
    <link href="{{ global_asset('assets/vendors/font-awesome/css/font-awesome.css') }}" rel="stylesheet" />
    <link href="{{ global_asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" />
    <link href="{{ global_asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <link id="argonstyle" href="{{ global_asset('assets/css/argon-dashboard.min28b5.css?v=2.0.0') }}"
        rel="stylesheet" />
    <link id="pagestyle" href="{{ global_asset('assets/css/style.css') }}" rel="stylesheet" />
    <link id="flagstyle" href="{{ global_asset('assets/css/flag.css') }}" rel="stylesheet" /> --}}
    <link id="printstyle" href="{{ asset('css/print-invoice.css') }}" rel="stylesheet" />
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>

<body onload="">
    @yield('content')

    <script type="text/javascript">
        "use strict";

        window.onload = function() {
            // setTimeout(function() {
            //     window.close();
            // }, 10000);

            const countdownElement = document.getElementById('countdown');
            let countdown = 10;

            const countdownInterval = setInterval(() => {
                countdown--;
                countdownElement.textContent = countdown;
                if (countdown <= 0) {
                    clearInterval(countdownInterval);
                    window.close();
                }
            }, 1000);
        }

        const print = () => {
            const printBtn = document.getElementById('print-button');
            const closeBtn = document.getElementById('close-button');

            printBtn.style.display = 'none'
            closeBtn.style.display = 'none'

            window.open('', '', 'left=0,top=0,width=800,height=600,toolbar=0,scrollbars=0,status=0');
            window.print();

            setTimeout(function() {
                window.close();
            }, 1);
        }
    </script>
</body>

</html>
