<!-- Edit Phone Number Modal -->
<style>
    .editPhoneNumberModal {
        color: black;
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(0, 0, 0, 0.8);
    }

    .editPhoneNumberModalContent {
        background-color: white;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        padding: 1.5rem;
        width: 100%;
        max-width: 28rem;
        margin-left: 0.75rem;
        margin-right: 0.75rem;
        position: relative;
    }

    .editPhoneNumberModalCloseButton {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        color: #6B7280;
        transition: color 0.2s ease-in-out;
    }

    .editPhoneNumberModalCloseButton:hover {
        color: #374151;
    }

    .editPhoneNumberModalTitle {
        font-size: 1.25rem;
        line-height: 1.75rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 1rem;
    }

    .editPhoneNumberCurrentNumber {
        text-align: center;
        /* color: #4B5563; */
        margin-bottom: 1rem;
    }

    .editPhoneNumberFormLabel {
        display: block;
        font-size: 0.875rem;
        line-height: 1.25rem;
        font-medium;
        color: #374151;
        margin-bottom: 0.75rem;
    }

    .editPhoneNumberFormInput {
        margin-top: 0.25rem;
        display: block;
        width: 100%;
        border-width: 1px;
        border-color: #D1D5DB;
        border-radius: 0.375rem;
        /* box-shadow: 0 0 0 0 rgba(66, 153, 225, 0.5); */
        /* focus-ring-color: #6366F1; */
        focus-ring-opacity: 0.5;
        padding: 0.5rem;
    }

    /* .editPhoneNumberFormInput:focus {
        border-color: #6366F1;
        outline: none;
        ring-width: 0.25rem;
    } */

    .editPhoneNumberFormDivider {
        margin-top: 1rem;
        margin-bottom: 1rem;
        border-color: #E5E7EB;
    }

    .editPhoneNumberSubmitButton {
        background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        color: {{ config('ids-login.ids_my_account_page.button_color_label') }};
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        padding-left: 1rem;
        padding-right: 1rem;
        font-weight: 600;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        transition: background-color 0.2s ease-in-out;
    }

    #editPhoneNumberSubmitButton:hover {
       opacity: 0.8;
    }

    .editPhoneNumberSubmitButtonContainer {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
    }
    #editPhoneNumberModal.hidden {
        display: none;
    }

    .request-new-phone-otp-btn {
        background-color: transparent;
        border: none;
        color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        cursor: pointer;
        text-decoration: underline;
        font-size: 0.875rem;
    }

    .request-new-phone-otp-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    #editPhoneNumberModal input[type="text"],
    #editPhoneNumberModal input[type="password"] {
        margin-top: 0.25rem;
        display: block;
        width: 100%;
        border-width: 1px;
        border-color: #D1D5DB;
        border-radius: 0.375rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        transition-property: all;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
        padding: 0.5rem;
    }
</style>

<div class="editPhoneNumberModal hidden" id="editPhoneNumberModal">
    <div class="editPhoneNumberModalContent">
        <button class="editPhoneNumberModalCloseButton focus:outline-none" onclick="closeEditPhoneNumberModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2 class="editPhoneNumberModalTitle">@lang('ids-login::ids.change_phone_number')</h2>
        <div class="editPhoneNumberCurrentNumber">@lang('ids-login::ids.current'): {{ auth()->user()->phone_no }}</div>
        <form id="editPhoneNumberForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label class="editPhoneNumberFormLabel" for="phone_number">@lang('ids-login::ids.new_phone_number')</label>
                <input style="background-color: unset;" class="editPhoneNumberFormInput" id="phone_number" name="phone_number" type="text" placeholder="@lang('ids-login::ids.enter_new_phone_number')">
            </div>
            <hr class="editPhoneNumberFormDivider">
            <div class="mb-4">
                <label class="editPhoneNumberFormLabel" for="password">@lang('ids-login::ids.current_password')</label>
                @include('ids-login::my-account.components.toggleable-password-input',['input_id'=>'phone-password'])
            </div>
            <div class="editPhoneNumberSubmitButtonContainer">
                <button id="editPhoneNumberSubmitButton" class="editPhoneNumberSubmitButton" type="submit">@lang('ids-login::ids.get_otp')</button>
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
            let token = document.querySelector('input[name="csrf_token_ids"]').getAttribute('value');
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
            footer: '<button id="request-new-otp" class="request-new-phone-otp-btn" disabled>@lang('ids-login::ids.request_new_otp') (3:00)</button>',
            preConfirm: async (otp) => {
                let url = '{{ route('ajax.my_account.confirm_update_phone_number') }}';
                let formData = new FormData(document.getElementById('editPhoneNumberForm'));
                formData.append('otp', otp);
                formData.set('country_code', '+' + iti.getSelectedCountryData().dialCode);
                let token = document.querySelector('input[name="csrf_token_ids"]').getAttribute('value');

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