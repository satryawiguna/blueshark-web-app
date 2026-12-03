<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{ state: $wire.$entangle('{{ $getStatePath() }}') }">
        <div class="broadcast-message-group grid grid-cols-12 gap-3 bg-[#141414]">
            <div
                class="format-textarea fi-input-wrp flex overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-gray-950/10 transition duration-75 [&:not(:has(.fi-ac-action:focus))]:focus-within:ring-2">
                <textarea rows="7" x-model="state"
                    class="block h-full w-full border-none bg-transparent px-3 py-1.5 text-base text-gray-950 placeholder:text-gray-400 focus:ring-0 disabled:text-gray-500 disabled:[-webkit-text-fill-color:theme(colors.gray.500)] disabled:placeholder:[-webkit-text-fill-color:theme(colors.gray.400)] sm:text-sm sm:leading-6"></textarea>
            </div>

            <div class="format-list col-span-4">
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($formatters as $format => $label)
                        <x-filament::button size="xs" color="gray"
                            @click="state = addVariableToBroadcastMessage($event.target, '{{ $format }}')">
                            {{ $label }}
                        </x-filament::button>
                        </template>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>

@once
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
@endonce
