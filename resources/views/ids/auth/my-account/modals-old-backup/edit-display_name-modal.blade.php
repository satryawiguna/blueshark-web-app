<!-- Edit Display Name Modal -->
<div id="editNameModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-80 hidden">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-3 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 focus:outline-none" onclick="closeEditNameModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2 class="text-xl font-bold text-center mb-4">@lang('ids-login::ids.edit_display_name')</h2>
        <div class="mb-4 text-center text-gray-600">@lang('ids-login::ids.current'): {{ auth()->user()->name }}</div>
        <form id="editNameForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-3">@lang('ids-login::ids.new_display_name')</label>
                <input type="text" id="name" name="name" value="{{ auth()->user()->name }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" placeholder="@lang('ids-login::ids.enter_new_display_name')">
            </div>
            <hr class="my-4">
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-3">@lang('ids-login::ids.current_password')</label>
                <input type="password" id="password" name="password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2" placeholder="@lang('ids-login::ids.enter_current_password')">
            </div>
            <div class="flex justify-center mt-6">
                <button type="submit" class=" bg-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}] text-[{{ config('ids-login.ids_my_account_page.button_color_label') }}] hover:bg-opacity-90 py-2 px-4 text-white font-semibold rounded-lg shadow-md focus:ring-[{{ config('ids-login.ids_my_account_page.my_account_color_theme') }}]">@lang('ids-login::ids.save_changes')</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditNameModal() {
        document.getElementById('editNameModal').classList.remove('hidden');
    }

    function closeEditNameModal() {
        document.getElementById('editNameModal').classList.add('hidden');
    }

    document.getElementById('editNameForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let submitButton = e.target.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '@lang('ids-login::ids.saving')...';
        let url = '{{ route('ajax.my_account.update_name') }}';
        let formData = new FormData(document.getElementById('editNameForm'));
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
                closeEditNameModal();
                window.location.reload();
            } else {
                response.json().then(data => {
                    Swal.fire('@lang('ids-login::ids.error')', data.message, 'info');
                });
            }
        }).catch(error => {
            submitButton.disabled = false;
            submitButton.innerHTML = '@lang('ids-login::ids.save')';
            Swal.fire('@lang('ids-login::ids.error')', '@lang('ids-login::ids.error_occurred')', 'error');
        });
    });
</script>