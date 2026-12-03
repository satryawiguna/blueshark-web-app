<!-- Edit Email Modal -->
<div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-80 hidden" id="editEmailModal">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-3 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 focus:outline-none" onclick="closeEditEmailModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2  class="text-xl font-bold text-center mb-4">@lang('ids-login::ids.change_email')</h2>
        <div class="mb-4 text-center text-gray-600">@lang('ids-login::ids.current'): {{ auth()->user()->email }}</div>
        <form id="editEmailForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-3" for="email">@lang('ids-login::ids.new_email')</label>
                <input class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" id="email" name="email" type="email" value="" placeholder="@lang('ids-login::ids.enter_new_email')">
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
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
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
            footer: '<button id="request-new-otp" class="btn btn-secondary" disabled>@lang('ids-login::ids.request_new_otp') (3:00)</button>',
            preConfirm: async (otp) => {
                let url = '{{ route('ajax.my_account.confirm_update_email') }}';
                let formData = new FormData(document.getElementById('editEmailForm'));
                formData.append('otp', otp);
                let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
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
                let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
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