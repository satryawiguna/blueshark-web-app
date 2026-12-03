<!-- Edit Password Modal -->
<style>
    .editPasswordModal {
        color: black;
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(0, 0, 0, 0.8);
        /* bg-black bg-opacity-80 */
        hidden: true;
    }

    .editPasswordModalContent {
        background-color: white;
        border-radius: 0.5rem;
        /* rounded-lg */
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        /* shadow-lg */
        padding: 1.5rem;
        /* p-6 */
        width: 100%;
        max-width: 28rem;
        /* max-w-md */
        margin-left: 0.75rem;
        /* mx-3 */
        margin-right: 0.75rem;
        /* mx-3 */
        position: relative;
    }

    .editPasswordModalCloseButton {
        position: absolute;
        top: 0.5rem;
        /* top-2 */
        right: 0.5rem;
        /* right-2 */
        color: #718096;
        /* text-gray-500 */
        transition: color 0.2s ease-in-out;
        /* hover:text-gray-700 */
        border: none;
        background: none;
        cursor: pointer;
    }

    .editPasswordModalCloseButton:hover {
        color: #4a5568;
        /* text-gray-700 */
    }

    .editPasswordModalTitle {
        font-size: 1.25rem;
        /* text-xl */
        font-weight: 700;
        /* font-bold */
        text-align: center;
        margin-bottom: 1rem;
        /* mb-4 */
    }

    .editPasswordFormLabel {
        display: block;
        font-size: 0.875rem;
        /* text-sm */
        font-weight: 500;
        /* font-medium */
        color: #4a5568;
        /* text-gray-700 */
        margin-bottom: 0.25rem;
    }

    .editPasswordFormInput {
        margin-top: 0.25rem;
        display: block;
        width: 100%;
        border-width: 1px;
        border-color: #cbd5e0;
        /* border-gray-300 */
        border-radius: 0.375rem;
        /* rounded-md */
        box-shadow: 0 0 0 0 rgba(0, 0, 0, 0.0);
        /* shadow-sm */
        padding: 0.5rem;
        /* p-2 */
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .editPasswordFormInput:focus {
        border-color: #63b3ed;
        /* border-indigo-500 */
        outline: 0;
        box-shadow: 0 0 0 3px rgba(99, 179, 237, 0.5);
        /* ring-indigo-200 ring-opacity-50 */
    }

    .editPasswordFormButtonContainer {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
        /* mt-6 */
    }

    .editPasswordFormButton {
        background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        color: {{ config('ids-login.ids_my_account_page.button_color_label') }};
        transition: background-color 0.2s ease-in-out;
        /* hover:bg-opacity-90 */
        padding-top: 0.5rem;
        /* py-2 */
        padding-bottom: 0.5rem;
        /* py-2 */
        padding-left: 1rem;
        /* px-4 */
        padding-right: 1rem;
        /* px-4 */
        font-weight: 600;
        /* font-semibold */
        border-radius: 0.5rem;
        /* rounded-lg */
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        /* shadow-md */
        border: none;
        cursor: pointer;
    }

    .editPasswordFormButton:hover {
        opacity: 0.9;
    }
    .editPasswordModal.hidden {
        display: none !important;
    }
    #editPasswordModal input[type="text"],
    #editPasswordModal input[type="password"] {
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

<div id="editPasswordModal" class="editPasswordModal hidden">
    <div class="editPasswordModalContent">
        <button class="editPasswordModalCloseButton" onclick="closeEditPasswordModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2 class="editPasswordModalTitle">@lang('ids-login::ids.change_password')</h2>
        <form id="editPasswordForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label for="old_password" class="editPasswordFormLabel">@lang('ids-login::ids.current_password')</label>
                @include('ids-login::my-account.components.toggleable-password-input',['input_id'=>'old_password-password','name'=>'old_password'])
            </div>
            <div class="mb-4">
                <label for="new_password" class="editPasswordFormLabel">@lang('ids-login::ids.new_password')</label>
                <div style="position: relative;">
                    <input style="background-color: unset;" type="password" id="new_password-password" name="new_password" placeholder="@lang('ids-login::ids.enter_current_password')">
                    <button type="button" onclick="togglePasswordVisibilityNew('new_password-password')"
                        class="toggle-password-button">
                        <svg id="password-icon" class="password-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path id="eye-open-new" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path id="eye-open-new"
                                d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68">
                            </path>
                            <path id="eye-open-new"
                                d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                            <line id="eye-open-new" x1="2" x2="22" y1="2" y2="22"></line>
                            <path id="eye-closed-new" class="hidden"
                                d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                            <circle id="eye-closed-new" class="hidden" cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                    
                    <script>
                        function togglePasswordVisibilityNew(password_input_id) {
                            const passwordInput = document.getElementById(password_input_id);
                            const eyeOpenPaths = document.querySelectorAll('#eye-open-new');
                            const eyeClosedPaths = document.querySelectorAll('#eye-closed-new');

                            if (passwordInput.type === 'password') {
                                passwordInput.type = 'text';
                                eyeOpenPaths.forEach(path => path.classList.add('hidden'));
                                eyeClosedPaths.forEach(path => path.classList.remove('hidden'));
                            } else {
                                passwordInput.type = 'password';
                                eyeOpenPaths.forEach(path => path.classList.remove('hidden'));
                                eyeClosedPaths.forEach(path => path.classList.add('hidden'));
                            }
                        }
                    </script>
                </div>
            </div>
            <div class="editPasswordFormButtonContainer">
                <button type="submit" class="editPasswordFormButton">@lang('ids-login::ids.change_password')</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditPasswordModal() {
        document.getElementById('editPasswordModal').classList.remove('hidden');
    }

    function closeEditPasswordModal() {
        document.getElementById('editPasswordModal').classList.add('hidden');
    }

    document.getElementById('editPasswordForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let submitButton = e.target.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '@lang('ids-login::ids.saving')';
        let url = '{{ route('ajax.my_account.update_password') }}';
        let formData = new FormData(document.getElementById('editPasswordForm'));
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
                closeEditPasswordModal();
                Swal.fire('@lang('ids-login::ids.success')', '@lang('ids-login::ids.password_updated_successfully')', 'success').then(() => {
                    window.location.reload();
                });
            } else {
                response.json().then(data => {
                    Swal.fire('@lang('ids-login::ids.error')', data.message, 'error');
                });
            }
        }).catch(error => {
            submitButton.disabled = false;
            submitButton.innerHTML = '@lang('ids-login::ids.save')';
            Swal.fire('@lang('ids-login::ids.error')', '@lang('ids-login::ids.an_error_occurred')', 'error');
        });
    });
</script>