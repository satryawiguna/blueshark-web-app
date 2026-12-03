<!-- Edit Display Name Modal -->
<style>
    #editNameModal {
        color: black;
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(0, 0, 0, 0.8);
        display: none;
    }

    #editNameModal .modal-container {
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

    #editNameModal .close-button {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        color: #6B7280;
        transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform;
        transition-duration: 150ms;
        cursor: pointer;
    }

    #editNameModal h2 {
        font-size: 1.25rem;
        line-height: 1.75rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 1rem;
    }

    #editNameModal .current-name {
        margin-bottom: 1rem;
        text-align: center;
        color: #4B5563;
    }

    #editNameModal .form-group {
        margin-bottom: 1rem;
    }

    #editNameModal label {
        display: block;
        font-size: 0.875rem;
        line-height: 1.25rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.75rem;
    }

    #editNameModal input[type="text"],
    #editNameModal input[type="password"] {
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

    #editNameModal hr {
        margin-top: 1rem;
        margin-bottom: 1rem;
        border-color: inherit;
    }

    #editNameModal .button-container {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
    }

    #editNameModal button[type="submit"] {
        background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};
        color: {{ config('ids-login.ids_my_account_page.button_color_label') }};
        transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform;
        transition-duration: 150ms;
        padding: 0.5rem 1rem;
        font-weight: 600;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        cursor: pointer;
        border: none;
    }

    #editNameModal button[type="submit"]:hover {
        opacity: 0.8;
    }
</style>

<div id="editNameModal">
    <div class="modal-container">
        <button class="close-button" onclick="closeEditNameModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2>@lang('ids-login::ids.edit_display_name')</h2>
        <div class="current-name">@lang('ids-login::ids.current'): {{ auth()->user()->name }}</div>
        <form id="editNameForm" method="POST" action="">
            @csrf
            <div class="form-group">
                <label for="name">@lang('ids-login::ids.new_display_name')</label>
                <input style="background-color: unset;" type="text" id="name" name="name" value="{{ auth()->user()->name }}" placeholder="@lang('ids-login::ids.enter_new_display_name')">
            </div>
            <hr>
            <div class="form-group">
                <label for="password">@lang('ids-login::ids.current_password')</label>
                @include('ids-login::my-account.components.toggleable-password-input',['input_id'=>'name-password'])
            </div>
            <div class="button-container">
                <button type="submit">@lang('ids-login::ids.save_changes')</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditNameModal() {
        document.getElementById('editNameModal').style.display = 'flex';
    }

    function closeEditNameModal() {
        document.getElementById('editNameModal').style.display = 'none';
    }

    document.getElementById('editNameForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let submitButton = e.target.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '@lang('ids-login::ids.saving')...';
        let url = '{{ route('ajax.my_account.update_name') }}';
        let formData = new FormData(document.getElementById('editNameForm'));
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