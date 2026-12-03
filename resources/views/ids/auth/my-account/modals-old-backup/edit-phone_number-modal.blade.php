<!-- Edit Phone Number Modal -->
<div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-80 hidden" id="editPhoneNumberModal">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-3 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 focus:outline-none" onclick="closeEditPhoneNumberModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2 style="color: black;" class="text-xl font-bold text-center mb-4">@lang('ids-login::ids.change_phone_number')</h2>
        <div class="mb-4 text-center text-gray-600">@lang('ids-login::ids.current'): {{ auth()->user()->phone_no }}</div>
        <form id="editPhoneNumberForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-3" for="phone_number">@lang('ids-login::ids.new_phone_number')</label>
                <input class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" id="phone_number" name="phone_number" type="text" placeholder="@lang('ids-login::ids.enter_new_phone_number')">
            </div>
            <hr class="my-4">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-3" for="password">@lang('ids-login::ids.current_password')</label>
                <input class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" id="password" name="password" type="password" placeholder="@lang('ids-login::ids.enter_current_password')">
            </div>
            <div class="flex justify-center mt-6">
                <button class=" bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-[{{ config('ids-login.ids_my_account_page.button_color_label') }}] hover:bg-opacity-90 py-2 px-4 text-white font-semibold rounded-lg shadow-md focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]" type="submit">@lang('ids-login::ids.get_otp')</button>
            </div>
        </form>
    </div>
</div>

<script>
    let otpTimer = null;
    let attemptCount = 0;

    function openEditPhoneNumberModal() {
        document.getElementById('editPhoneNumberModal').classList.remove('hidden');
    }

    function closeEditPhoneNumberModal() {
        document.getElementById('editPhoneNumberModal').classList.add('hidden');
    }

    document.getElementById('editPhoneNumberForm').addEventListener('submit', function(e) {
        e.preventDefault();
        closeEditPhoneNumberModal();
        showOtpMethod();

    });

    function showOtpMethod() {
        // Determine if Call button should be shown
        const callButton =
            attemptCount >= 2 ?
            `
            <button id="call" class="btn btn-primary" data-method="call">
                <i class="fas fa-phone-alt"></i> @lang('ids-login::ids.call')
            </button>
        ` :
            '';

        Swal.fire({
            title: '@lang('ids-login::ids.otp_method')',
            html: `
                <p>@lang('ids-login::ids.choose_otp_method') ` + iti.getNumber() + `.</p>
                <br /><br />
                <div id="otp-btns" style="display: flex; gap: 10px; justify-content: center;">
                    <button id="sms" data-method="sms" class="btn btn-primary">
                        <i class="fas fa-sms"></i> @lang('ids-login::ids.sms')
                    </button>
                    <button id="whatsapp" data-method="whatsapp" class="btn btn-primary" style="background-color: #25d366 !important;">
                        <i class="fab fa-whatsapp"></i> @lang('ids-login::ids.whatsapp')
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
        $(document).on('click', '#sms, #whatsapp, #call', function() {
            Swal.showLoading();
            $('#otp-btns').hide();

            attemptCount++; // Increment attempt count on each selection

            const method = $(this).data('method');

            // Call IDS using AJAX
            let url = '{{ route('ajax.my_account.update_phone_number') }}';
            let formData = new FormData(document.getElementById('editPhoneNumberForm'));
            let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            formData.set('country_code', '+' + iti.getSelectedCountryData().dialCode);
            if (method === 'whatsapp') {
                formData.append('is_whatsapp', true);
            } else if (method === 'call') {
                formData.append('is_phone', true);
            }

            $.ajax({
                url: '{{ route('ajax.my_account.update_phone_number') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token
                },
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.hideLoading();
                    console.log(response);
                    showOtpInput(method);
                },
                error: function(xhr) {
                    Swal.hideLoading();
                    console.log(xhr.responseText);
                    Swal.fire('@lang('ids-login::ids.error')!', xhr.responseJSON.message, 'error');
                }
            });
        });
    }

    function showOtpInput(method) {
        if (otpTimer !== null) clearInterval(otpTimer); // Clear existing timer

        // Timer countdown
        const otpTimeout = 30 * 1000; // 30 seconds
        const endTime = Date.now() + otpTimeout;

        Swal.fire({
            title: `@lang('ids-login::ids.enter_otp_sent_via') ${method}`,
            input: 'text',
            inputAttributes: {
                autocapitalize: 'off',
                placeholder: '@lang('ids-login::ids.enter_otp_phone_number')',
            },
            showCancelButton: false,
            confirmButtonText: '@lang('ids-login::ids.verify')',
            showLoaderOnConfirm: true,
            footer: '<button id="request-new-otp" class="btn btn-secondary" disabled>@lang('ids-login::ids.request_new_otp') (3:00)</button>',
            preConfirm: async (otp) => {
                let url = '{{ route('ajax.my_account.confirm_update_phone_number') }}';
                let formData = new FormData(document.getElementById('editPhoneNumberForm'));
                formData.append('otp', otp);
                formData.set('country_code', '+' + iti.getSelectedCountryData().dialCode);
                let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                try {
                    let response = await $.ajax({
                        url: url,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token
                        },
                        data: formData,
                        processData: false,
                        contentType: false
                    });

                    Swal.fire('@lang('ids-login::ids.verified')!', '@lang('ids-login::ids.otp_verified_phone_number')', 'success').then(() => {
                        window.location.reload();
                    });
                } catch (xhr) {
                    console.log(xhr.responseText);

                    Swal.fire({
                        title: '@lang('ids-login::ids.error')!',
                        text: xhr.responseJSON.message,
                        icon: 'error',
                        confirmButtonText: '@lang('ids-login::ids.ok')'
                    }).then(() => {
                        showOtpInput(method);
                    });
                }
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
                $('#request-new-otp').prop('disabled', false).text('@lang('ids-login::ids.request_new_otp')');
            } else {
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                $('#request-new-otp').text(`@lang('ids-login::ids.request_new_otp') (${minutes}:${seconds})`);
            }
        }, 1000);

        // Handle "Request New OTP" button
        $(document).off('click', '#request-new-otp');
        $(document).on('click', '#request-new-otp', function() {
            if (!$(this).prop('disabled')) {
                // Swal.fire('@lang('ids-login::ids.new_otp_requested')', '@lang('ids-login::ids.new_otp_sent')', 'info');
                showOtpMethod(); // Restart OTP method selection
            }
        });
    }
</script>