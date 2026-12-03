<!-- Edit Password Modal -->
<div id="editPasswordModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-80 hidden">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-3 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 focus:outline-none" onclick="closeEditPasswordModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2  class="text-xl font-bold text-center mb-4">@lang('ids-login::ids.change_password')</h2>
        <form id="editPasswordForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label for="old_password" class="block text-sm font-medium text-gray-700">@lang('ids-login::ids.current_password')</label>
                <input type="password" id="old_password" name="old_password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" placeholder="@lang('ids-login::ids.enter_current_password')">
            </div>
            <div class="mb-4">
                <label for="new_password" class="block text-sm font-medium text-gray-700">@lang('ids-login::ids.new_password')</label>
                <input type="password" id="new_password" name="new_password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" placeholder="@lang('ids-login::ids.enter_new_password')">
            </div>
            <div class="flex justify-center mt-6">
                <button type="submit" class=" bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-[{{ config('ids-login.ids_my_account_page.button_color_label') }}] hover:bg-opacity-90 py-2 px-4 text-white font-semibold rounded-lg shadow-md focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">@lang('ids-login::ids.change_password')</button>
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