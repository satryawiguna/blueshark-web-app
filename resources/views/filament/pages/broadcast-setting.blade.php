<div class="py-8">
    <x-filament-panels::form wire:submit="save">
        {{ $this->form }}

        <x-filament-panels::form.actions :actions="$this->getFormActions()" />

    </x-filament-panels::form>
</div>

@push('scripts')
    <script>
        if (typeof addVariableToBroadcastMessage !== 'function') {
            function addVariableToBroadcastMessage(el, text) {
                // The corresponding textarea element.
                const textarea = el.closest('.broadcast-message-group')?.children[0].children[0];

                // Get the current cursor position or selection
                const startPos = textarea.selectionStart;
                const endPos = textarea.selectionEnd;

                // Insert the text at the cursor's position
                const currentText = textarea.value;

                // Set the new value of the textarea
                textarea.value = currentText.slice(0, startPos) + text + currentText.slice(endPos);

                // Move the cursor after the inserted text
                textarea.selectionStart = textarea.selectionEnd = startPos + text.length;

                textarea.focus();

                return textarea.value
            }
        }
    </script>
@endpush
