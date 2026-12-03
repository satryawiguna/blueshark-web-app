<!-- Edit Email Modal -->
<style>
    .edit-email-modal {
        color: black;
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(0, 0, 0, 0.8);
        z-index: 1000; /* Ensure it's on top */
    }

    .edit-email-modal.hidden {
        display: none;
    }

    .edit-email-content {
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

    .edit-email-close-button {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        color: #718096;
        transition: color 0.2s ease-in-out;
    }

    .edit-email-close-button:hover {
        color: #4a5568;
    }

    .edit-email-title {
        font-size: 1.25rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 1rem;
    }

    .edit-email-current-email {
        text-align: center;
        margin-bottom: 1rem;
    }

    .edit-email-form-group {
        margin-bottom: 1rem;
    }

    .edit-email-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #4a5568;
        margin-bottom: 0.75rem;
    }

    .edit-email-input {
        margin-top: 0.25rem;
        display: block;
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        box-shadow: 0 0 0 0 transparent;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        padding: 0.5rem;
    }

    .edit-email-hr {
        margin-top: 1rem;
        margin-bottom: 1rem;
        border: 0;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
    }

    .edit-email-submit-button {
        background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        color: {{ config('ids-login.ids_my_account_page.button_color_label') }};
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-weight: 600;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        transition: background-color 0.2s ease-in-out;
        cursor: pointer;
        border: none;
    }

    .edit-email-submit-button:hover {
        opacity: 0.9;
    }

    .edit-email-button-container {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
    }

    .request-new-email-otp-btn {
        background-color: transparent;
        border: none;
        color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        cursor: pointer;
        text-decoration: underline;
        font-size: 0.875rem;
    }

    .request-new-email-otp-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    #editEmailModal input[type="text"],
    #editEmailModal input[type="password"] {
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

<div class="edit-email-modal hidden" id="editEmailModal">
    <div class="edit-email-content">
        <button class="edit-email-close-button focus:outline-none" onclick="closeEditEmailModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2 class="edit-email-title">@lang('ids-login::ids.change_email')</h2>
        <div class="edit-email-current-email">@lang('ids-login::ids.current'): {{ auth()->user()->email }}</div>
        <form id="editEmailForm" method="POST" action="">
            @csrf
            <div class="edit-email-form-group">
                <label class="edit-email-label" for="email">@lang('ids-login::ids.new_email')</label>
                <input style="background-color: unset;" class="edit-email-input" id="email" name="email" type="email" value="" placeholder="@lang('ids-login::ids.enter_new_email')">
            </div>
            <hr class="edit-email-hr">
            <div class="edit-email-form-group">
                <label class="edit-email-label" for="password">@lang('ids-login::ids.current_password')</label>
                @include('ids-login::my-account.components.toggleable-password-input',['input_id'=>'email-password'])
            </div>
            <div class="edit-email-button-container">
                <button class="edit-email-submit-button" type="submit">@lang('ids-login::ids.get_otp')</button>
            </div>
        </form>
    </div>
</div>


<script>
    // Edit Email Modal
    function openEditEmailModal() {
        document.getElementById('editEmailModal').classList.remove('hidden');
    }

    function closeEditEmailModal() {
        document.getElementById('editEmailModal').classList.add('hidden');
    }

    document.getElementById('editEmailForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let submitButton = e.target.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '@lang('ids-login::ids.sending_otp')...';
        let url = '{{ route('ajax.my_account.update_email') }}';
        let formData = new FormData(document.getElementById('editEmailForm'));
        let token = document.querySelector('input[name="csrf_token_ids"]').getAttribute('value');
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token
            },
            body: formData
        }).then(response => {
            submitButton.disabled = false;
            submitButton.innerHTML = '@lang('ids-login::ids.save')';
            if (response.ok) {
                closeEditEmailModal();
                showEmailOtpInput('@lang('ids-login::ids.email')');
            } else {
                response.json().then(data => {
                    Swal.fire('@lang('ids-login::ids.error')', data.message, 'error');
                });
            }
        }).catch(error => {
            submitButton.disabled = false;
            submitButton.innerHTML = '@lang('ids-login::ids.save')';
            Swal.fire('@lang('ids-login::ids.error')', '@lang('ids-login::ids.try_again')', 'error');
        });
    });

    

    let otpTimerEmail = null;

    function showEmailOtpInput(method) {
        if (otpTimerEmail !== null) clearInterval(otpTimerEmail); // Clear existing timer

        // Timer countdown
        const otpTimeout = 30 * 1000; // 30 seconds
        const endTime = Date.now() + otpTimeout;

        Swal.fire({
            title: `@lang('ids-login::ids.enter_otp_sent_via') ${method}`,
            input: 'text',
            inputAttributes: {
                autocapitalize: 'off',
                placeholder: '@lang('ids-login::ids.enter_otp')',
            },
            showCancelButton: false,
            confirmButtonText: '@lang('ids-login::ids.verify')',
            showLoaderOnConfirm: true,
            footer: '<button id="request-new-otp" class="request-new-email-otp-btn" disabled>@lang('ids-login::ids.request_new_otp') (3:00)</button>',
            preConfirm: async (otp) => {
                let url = '{{ route('ajax.my_account.confirm_update_email') }}';
                let formData = new FormData(document.getElementById('editEmailForm'));
                formData.append('otp', otp);
                let token = document.querySelector('input[name="csrf_token_ids"]').getAttribute('value');
                try {
                    let response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token
                        },
                        body: formData
                    });
                    if (response.ok) {
                        Swal.fire('@lang('ids-login::ids.verified')!', '@lang('ids-login::ids.otp_verified')', 'success').then(() => {
                            window.location.reload();
                        });
                    } else {
                        let data = await response.json();
                        Swal.fire({
                            title: '@lang('ids-login::ids.error')!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonText: '@lang('ids-login::ids.ok')'
                        }).then(() => {
                            showEmailOtpInput('@lang('ids-login::ids.email')');
                        });
                    }
                } catch (error) {
                    Swal.fire({
                        title: '@lang('ids-login::ids.error')!',
                        text: '@lang('ids-login::ids.try_again')',
                        icon: 'error',
                        confirmButtonText: '@lang('ids-login::ids.ok')'
                    }).then(() => {
                        showEmailOtpInput('@lang('ids-login::ids.email')');
                    });
                }
            
            },
            
            allowOutsideClick: false,
            allowEscapeKey: false,
        }).then((result) => {
            if (result.isConfirmed) {
                // Swal.showLoading();
            }
        });

        // Handle timer
        otpTimerEmail = setInterval(() => {
            const now = Date.now();
            const distance = endTime - now;

            if (distance <= 0) {
                clearInterval(otpTimerEmail);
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
                Swal.showLoading();
                this.disabled = true;
                let originalText = this.innerHTML;
                this.innerHTML = '@lang('ids-login::ids.sending')...';
                let url = '{{ route('ajax.my_account.update_email') }}';
                let formData = new FormData(document.getElementById('editEmailForm'));
                let token = document.querySelector('input[name="csrf_token_ids"]').getAttribute('value');
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    body: formData
                }).then(response => {
                    this.disabled = false;
                    this.innerHTML = originalText;
                    if (response.ok) {
                        Swal.fire('@lang('ids-login::ids.success')', '@lang('ids-login::ids.otp_sent')', 'success');
                        showEmailOtpInput('@lang('ids-login::ids.email')');
                    } else {
                        response.json().then(data => {
                            Swal.fire('@lang('ids-login::ids.error')', data.message, 'error');
                        });
                    }
                    Swal.hideLoading();
                }).catch(error => {
                    this.disabled = false;
                    this.innerHTML = originalText;
                    Swal.fire('@lang('ids-login::ids.error')', '@lang('ids-login::ids.try_again')', 'error');
                    Swal.hideLoading();
                });
            }
        });
    }
</script>