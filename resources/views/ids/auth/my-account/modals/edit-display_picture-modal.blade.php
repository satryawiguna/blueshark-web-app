<!-- Edit Display Picture Modal -->
<div class="fixed inset-0 flex items-center justify-center hidden" id="cropperModal">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-3 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 focus:outline-none" onclick="closeModal()">
            <i class="fas fa-times"></i>
        </button>
        <h2 class="text-xl font-bold text-center mb-4">@lang('ids-login::ids.crop_image')</h2>
        <div class="mb-4 text-center">
            <img id="image" style="max-width: 100%;">
        </div>
        <div class="mt-4">
            <label class="block text-center font-semibold" for="rotateSlider">@lang('ids-login::ids.rotate_image')</label>
            <input class="w-full" id="rotateSlider" type="range" value="0" style="accent-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }}; background-color: unset;" min="-180" max="180" oninput="rotateImage(this.value)">
        </div>
        <hr class="my-4">
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-3">@lang('ids-login::ids.current_password')</label>
            @include('ids-login::my-account.components.toggleable-password-input',['input_id'=>'picture-password'])
        </div>
        <div class="flex justify-center mt-6">
            <button id="crop-and-save-btn" class="text-white hover:opacity-75 py-2 px-4 font-semibold rounded-lg shadow-md focus:ring-blue-500" style="background-color: {{ config('ids-login.ids_my_account_page.my_account_color_theme') }};" onclick="cropImage()">@lang('ids-login::ids.crop_and_save')</button>
        </div>
    </div>
</div>

<input id="fileInput" type="file" style="display: none;" accept="image/*" onchange="openCropper(event)">

<style>
    #cropperModal {
        color: black;
        background-color: rgba(0, 0, 0, 0.8);
    }
    #crop-and-save-btn: hover {
        opacity: 0.8;
    }
    #cropperModal input[type="text"],
    #cropperModal input[type="password"] {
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


<script>
    let cropper;
    const modal = document.getElementById("cropperModal");
    const image = document.getElementById("image");
    const fileInput = document.getElementById("fileInput");
    const rotateSlider = document.getElementById("rotateSlider");

    function openFilePicker() {
        fileInput.click();
    }

    function openCropper(event) {
        const files = event.target.files;
        const done = (url) => {
            image.src = url;
            modal.classList.remove('hidden');
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 1,
            });
        };
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = () => {
                done(reader.result);
            };
            reader.readAsDataURL(files[0]);
        }
    }

    function closeModal() {
        modal.classList.add('hidden');
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        rotateSlider.value = 0;
        fileInput.value = ''; // Clear the file input value to allow re-selection of the same file
        fileInput.onchange = openCropper; // Re-attach the event listener
    }

    function cropImage() {
        const button = document.querySelector('#crop-and-save-btn');
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> @lang('ids-login::ids.saving')...';

        const canvas = cropper.getCroppedCanvas();
        canvas.toBlob((blob) => {
            const formData = new FormData();
            formData.append('profile_picture', blob);
            formData.append('password', $('#cropperModal #password').val());

            let token = document.querySelector('input[name="csrf_token_ids"]').getAttribute('value');
            
            $.ajax({
                url: '{{ route('ajax.my_account.update_display_picture') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token
                },
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    closeModal();
                    Swal.fire({
                        icon: 'success',
                        title: '@lang('ids-login::ids.profile_picture_updated')',
                        text: '@lang('ids-login::ids.profile_picture_updated_text')',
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
                        text: '@lang('ids-login::ids.error_occurred')'
                    });
                },
                complete: function() {
                    button.disabled = false;
                    button.innerHTML = '@lang('ids-login::ids.crop_and_save')';
                }
            });

        });
    }

    function rotateImage(degrees) {
        if (cropper) {
            cropper.rotateTo(degrees);
        }
    }
</script>