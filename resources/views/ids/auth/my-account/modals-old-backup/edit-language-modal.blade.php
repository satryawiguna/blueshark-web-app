<!-- Edit Language Modal -->
<div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-80 hidden" id="editLanguageModal">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-3 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 focus:outline-none" onclick="closeEditLanguageModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2 class="text-xl font-bold text-center mb-10">@lang('ids-login::ids.switch_language')</h2>
        <div class="mb-6 text-center">
            <div class="grid grid-cols-1 gap-6">
                <button class="bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white py-2 px-4 rounded-lg hover:opacity-80" type="button" onclick="setLanguage('en')">@lang('ids-login::ids.english')</button>
                <button class="bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white py-2 px-4 rounded-lg hover:opacity-80" type="button" onclick="setLanguage('zh')">@lang('ids-login::ids.chinese')</button>
                <button class="bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-white py-2 px-4 rounded-lg hover:opacity-80" type="button" onclick="setLanguage('ms')">@lang('ids-login::ids.malay')</button>
            </div>
        </div>
        <hr class="my-4">
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-3">@lang('ids-login::ids.current_password')</label>
            <input type="password" id="password" name="password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" placeholder="@lang('ids-login::ids.enter_current_password')">
        </div>
    </div>
</div>

<script>
    function openEditLanguageModal() {
        document.getElementById('editLanguageModal').classList.remove('hidden');
    }

    function setLanguage(language) {
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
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