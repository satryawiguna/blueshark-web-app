<!-- Edit Language Modal -->
<style>
    .editLanguageModal {
        color: black;
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(0, 0, 0, 0.8);
        z-index: 1000; /* Ensure it's on top */
    }

    .editLanguageModal.hidden {
        display: none;
    }

    .modalContent {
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

    .closeButton {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        color: #6B7280;
        transition: color 0.2s ease-in-out;
    }

    .closeButton:hover {
        color: #374151;
    }

    .modalTitle {
        font-size: 1.25rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .languageOptions {
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .languageGrid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .languageButton {
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        transition: opacity 0.2s ease-in-out;
        border: none;
        cursor: pointer;
        width: 100%; /* Make buttons full width */
    }

    .languageButton:hover {
        opacity: 0.8;
    }

    .separator {
        margin-top: 1rem;
        margin-bottom: 1rem;
        border: 0;
        height: 1px;
        background: #E5E7EB;
    }

    .passwordLabel {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.75rem;
    }

    .passwordInput {
        margin-top: 0.25rem;
        display: block;
        width: 100%;
        border: 1px solid #D1D5DB;
        border-radius: 0.375rem;
        box-shadow: 0 0 0 0 rgba(66, 153, 225, 0.5);
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        padding: 0.5rem;
    }

    .passwordInput:focus {
        border-color: #6366F1;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
    }

    #editLanguageModal input[type="text"],
    #editLanguageModal input[type="password"] {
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

<div class="editLanguageModal hidden" id="editLanguageModal">
    <div class="modalContent">
        <button class="closeButton focus:outline-none" onclick="closeEditLanguageModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2 class="modalTitle">@lang('ids-login::ids.switch_language')</h2>
        <div class="languageOptions">
            <div class="languageGrid">
                <button class="languageButton" style="background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }}" type="button" onclick="setLanguage('en',this)">@lang('ids-login::ids.english')</button>
                <button class="languageButton" style="background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }}" type="button" onclick="setLanguage('zh',this)">@lang('ids-login::ids.chinese')</button>
                <button class="languageButton" style="background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }}" type="button" onclick="setLanguage('ms',this)">@lang('ids-login::ids.malay')</button>
            </div>
        </div>
        <hr class="separator">
        <div class="mb-4">
            <label for="password" class="passwordLabel">@lang('ids-login::ids.current_password')</label>
            @include('ids-login::my-account.components.toggleable-password-input',['input_id'=>'language-password'])
        </div>
    </div>
</div>

<script>
    function openEditLanguageModal() {
        document.getElementById('editLanguageModal').classList.remove('hidden');
    }

    function setLanguage(language,btn) {
        let token = document.querySelector('input[name="csrf_token_ids"]').getAttribute('value');
        let originalText = btn.textContent;
        btn.textContent = '@lang('ids-login::ids.saving')...';
        $.ajax({
            url: '{{ route('ajax.my_account.update_language') }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': token
            },
            data: {
                default_language: language,
                password: $('#editLanguageModal #password').val()
            },
            success: function(data) {
                btn.textContent = originalText;
                Swal.fire({
                        icon: 'success',
                        title: '@lang('ids-login::ids.language_changed')',
                        text: '@lang('ids-login::ids.language_changed_successfully')',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
            },
            error: function(xhr, status, error) {
                btn.textContent = originalText;
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: '@lang('ids-login::ids.error')',
                    text: xhr.responseJSON.message
                });
            }
        });
    }

    function closeEditLanguageModal() {
        document.getElementById('editLanguageModal').classList.add('hidden');
    }
</script>