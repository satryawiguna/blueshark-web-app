<!-- Edit Display Name Modal -->

<div id="myAccountModal" class="my-account-modal"  style="max-height: 100vh; overflow-y: auto;">
    <input type="hidden" name="csrf_token_ids" value="{{ csrf_token() }}">
    <div class="my-account-modal-content" >
        <div class="my-account-content">
            <h1 class="my-account-title">
                {{ config('ids-login.ids_my_account_page.my_account_title') }}
            </h1>
            <p class="my-account-subtitle">
                {{ config('ids-login.ids_my_account_page.my_account_subtitle') }}
            </p>
            <div class="my-account-avatar-container">
                <div class="my-account-avatar-wrapper">
                    <img class="my-account-avatar" src="{{ $profile_picture??'/ids-login/img/profile.jpg' }}" alt="@lang('ids-login::ids.avatar')">
                    <button onclick="openFilePicker()" class="my-account-avatar-edit-button">
                        <svg class="my-account-avatar-edit-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="my-account-info-container">
                <label for="name" class="my-account-label">@lang('ids-login::ids.display_name')</label>
                <input type="text" id="name" name="name" value="{{auth()->user()->name}}" readonly class="my-account-input" >
                <button onclick="openEditNameModal()" class="my-account-edit-button">
                    <svg class="my-account-edit-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                    </svg>
                </button>
            </div>
            <div class="my-account-info-container">
                <label for="phone" class="my-account-label">@lang('ids-login::ids.phone_number')</label>
                <input type="tel" id="phone" name="phone" value="{{auth()->user()->phone_no}}" readonly class="my-account-input">
                <button onclick="openEditPhoneNumberModal()" class="my-account-edit-button">
                    <svg class="my-account-edit-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                </svg>
                </button>
            </div>
            <div class="my-account-info-container">
                <label for="email" class="my-account-label">@lang('ids-login::ids.email')</label>
                <input type="email" id="email" name="email" value="{{auth()->user()->email}}" readonly class="my-account-input">
                <button onclick="openEditEmailModal()" class="my-account-edit-button">
                    <svg class="my-account-edit-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                    </svg>
                </button>
            </div>
            
            <div class="my-account-info-container">
                <label for="password" class="my-account-label">@lang('ids-login::ids.change_password')</label>
                <input type="password" id="password" name="password" value="********" readonly class="my-account-input">
                <button onclick="openEditPasswordModal()" class="my-account-edit-button">
                    <svg class="my-account-edit-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                    </svg>
                </button>
            </div>
            <div class="my-account-info-container">
                <label for="language" class="my-account-label">@lang('ids-login::ids.language')</label>
                <input type="text" id="language" name="language" value="{{ app()->getLocale() }}" readonly class="my-account-input">
                <button onclick="openEditLanguageModal()" class="my-account-edit-button">
                    <svg class="my-account-edit-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l7-7a2.828 2.828 0 00-4-4l-7 7v3zM16 21H8a2 2 0 01-2-2v-4a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2z"></path>
                    </svg>
                </button>
            </div>
           
            <div class="my-account-button-container">
                <button type="button" onclick="hideMyAccountModal()" class="my-account-back-button">
                    @lang('ids-login::ids.close')
                </button>
            </div>

        </div>
    </div>
</div>

<style>
    .my-account-modal {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 0;
        display: none;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
    }

    .my-account-modal-content {
        max-height: 90vh;
        position: relative;
        width: 100%;
        max-width: 608px;
        margin-left: auto;
        margin-right: auto;
        border-radius: 0.5rem;
        background-color: #fff;
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.05);
        /* padding: 1.5rem; */
        overflow-y: auto;
        /* Hide scrollbar for Chrome, Safari and Opera */
        &::-webkit-scrollbar {
            width: 0 !important;
            display: none !important;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .my-account-content {
        padding: 2rem;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background-color: #fff;
    }

    .my-account-title {
        margin-bottom: 0.25rem;
        text-align: center;
        font-size: 1.5rem;
        line-height: 2rem;
        font-weight: 700;
        color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
    }

    .my-account-subtitle {
        margin-top: 1rem;
        margin-bottom: 1.5rem;
        text-align: center;
        color: #4a5568;
    }

    .my-account-avatar-container {
        display: flex;
        justify-content: center;
        position: relative;
    }

    .my-account-avatar-wrapper {
        position: relative;
        display: inline-block;
    }

    .my-account-avatar {
        width: 7.5rem;
        height: 7.5rem;
        border-radius: 9999px;
        display: inline-block;
    }

    .my-account-avatar-edit-button {
        position: absolute;
        bottom: 0;
        right: 0;
        display: inline-flex;
        align-items: center;
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        font-size: 0.875rem;
        line-height: 1.25rem;
        font-weight: 500;
        border-radius: 9999px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        color: #fff;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
    }

    .my-account-avatar-edit-button:hover {
        opacity: 0.8;
    }

    .my-account-avatar-edit-icon {
        width: 1.25rem;
        height: 1.25rem;
    }

    .my-account-info-container {
        position: relative;
        margin-top: 1.5rem;
    }

    .my-account-label {
        display: block;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        line-height: 1.25rem;
        font-weight: 500;
        color: #4a5568;
    }

    .my-account-input {
        display: block;
        width: 100%;
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        font-size: 0.875rem;
        line-height: 1.25rem;
        border-bottom-width: 2px;
        border-top: 0px;
        border-left: 0px;
        border-right: 0px;
        border-color: #d1d5db;
        background-color: transparent;
        cursor: not-allowed;
    }

    .my-account-edit-button {
        position: absolute;
        top: 1.5rem;
        right: 0;
        display: inline-flex;
        align-items: center;
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        font-size: 0.875rem;
        line-height: 1.25rem;
        font-weight: 500;
        border-radius: 9999px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        color: #fff;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
    }

    .my-account-edit-button:hover {
        opacity: 0.8;
    }

    .my-account-edit-icon {
        width: 1.25rem;
        height: 1.25rem;
    }

    .my-account-button-container {
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .my-account-back-button {
        display: flex;
        justify-content: center; /* Add this line */
        align-items: center; /* Add this line */
        width: 100%;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        padding-left: 1rem;
        padding-right: 1rem;
        font-size: 1rem;
        line-height: 1.5rem;
        font-weight: 600;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
        background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        color: {{ config('ids-login.ids_my_account_page.button_color_label') }};
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
    }

    .my-account-back-button:hover {
        opacity: 0.8;
    }

    .my-account-back-icon {
        width: 1.25rem;
        height: 1.25rem;
        margin-right: 0.5rem;
    }
</style>
<style>
    .toggle-password-button {
        position: absolute;
        top: 0;
        bottom: 0;
        right: 0;
        display: flex;
        align-items: center;
        z-index: 20;
        padding: 0 0.75rem;
        cursor: pointer;
        color: #9CA3AF;
        border-radius: 0.375rem;
        outline: none;
        transition: color 150ms;
    }

    .toggle-password-button:focus {
        color: #2563EB;
    }

    .password-icon {
        flex-shrink: 0;
        width: 1.375rem;
        height: 1.375rem;
    }

    /* .hidden {
        display: none;
    } */
</style>


{{-- @push('styles') --}}
<link href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">

<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgb(0,0,0);
        background-color: rgba(0,0,0,0.4);
        padding-top: 60px;
    }
    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }
    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    .iti {
        width: 100%;
        z-index: 2;
    }

    .iti__search-input {
        padding: 8px;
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

    .btn-secondary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .swal2-confirm {
        background-color: {{ config('ids-login.ids_auth_page.auth_color_theme') }};
        color : #fff;
    }

    #swal2-input {
        text-align: center;
    }

    .captcha-container {
        margin-bottom: 10px;
    }

</style>
{{-- @endpush --}}
@include('ids-login::my-account.modals.edit-display_name-modal')
@include('ids-login::my-account.modals.edit-phone_number-modal')
@include('ids-login::my-account.modals.edit-email-modal')
@include('ids-login::my-account.modals.edit-password-modal')
@include('ids-login::my-account.modals.edit-language-modal')
@include('ids-login::my-account.modals.edit-display_picture-modal')

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/intlTelInput.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<script>
    function openMyAccountModal() {
        document.getElementById('myAccountModal').style.display = 'flex';
    }

    function hideMyAccountModal() {
        document.getElementById('myAccountModal').style.display = 'none';
    }
</script>
<script>
    const input = document.querySelector('#phone_number');
    const iti = window.intlTelInput(input, {
        initialCountry: "auto",
        geoIpLookup: (success, failure) => {
            fetch("https://ipapi.co/json")
            .then((res) => res.json())
            .then((data) => success(data.country_code))
            .catch(() => failure());
        },
        loadUtilsOnInit: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/utils.js",
        autoPlaceholder: "aggressive",
        formatAsYouType: false,
        separateDialCode: true,
        formatOnDisplay:false,
        strictMode : true,
        hiddenInput: (input) => ({
            phone: "phone_full",
            country: "country_code"
            
        }),
        onlyCountries: [],
        countryOrder: ['my', 'sg', 'id', 'th', 'vn', 'ph', 'kh', 'la', 'mm', 'bn'],
        useFullscreenPopup: false,
    });
</script>

<script>
    function togglePasswordVisibility(password_input_id) {
        const passwordInput = document.getElementById(password_input_id);
        const eyeOpenPaths = document.querySelectorAll('#eye-open');
        const eyeClosedPaths = document.querySelectorAll('#eye-closed');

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