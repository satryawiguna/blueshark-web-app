<div id="content" class="content relative min-h-screen overflow-hidden">
    @include('livewire.subscribe.step', ['step' => 2])
    <div class="flex w-full flex-col justify-center py-4">
        <p class="mb-4 px-8 text-sm text-white">Select bank to proceed.</p>
        <form wire:submit.prevent="subscribe" id="subscribe-form" class="flex w-full flex-col items-center px-8">
            <div class="flex w-full flex-col items-center">
                <div class="mt-2 flex w-full flex-col gap-y-6">
                    <div>
                        <label for="purpose" class="mb-2 block text-sm font-medium text-white">Purpose</label>
                        <input type="text" id="purpose" name="purpose"
                            class="{{ $errors->has('purpose') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                            value="{{ $bill?->name }}" disabled />
                        @error('purpose')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="frequency" class="mb-2 block text-sm font-medium text-white">Frequency</label>
                        <input type="text" id="frequency" name="frequency"
                            class="{{ $errors->has('frequency') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                            value="{{ $bill?->frequency == 'MONTH' ? 'Monthly' : 'Yearly' }}" disabled />
                        @error('frequency')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="recurring_amount" class="mb-2 block text-sm font-medium text-white">Recurring
                            Amount</label>
                        <input type="text" id="recurring_amount" name="recurring_amount"
                            class="{{ $errors->has('recurring_amount') ? 'border-red-600 placeholder:text-red-600' : 'border-gray-300' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800"
                            value="{{ 'RM' . $bill?->amount }}" disabled />
                        @error('recurring_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div @if ($errors->has('banklist')) class="has-error" @endif>
                        <label for="banklist" class="mb-2 block text-sm font-medium text-white">Select Bank</label>
                        <select id="banklist" name="banklist" wire:model.defer="bank_id"
                            class="{{ $errors->has('banklist') ? 'border-red-600 text-red-600' : 'border-gray-300 text-white' }} block w-full rounded-lg border bg-[#111111] p-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-neutral-800">
                            <option value="">Select bank</option>
                            @foreach ($bank_list as $bank)
                                <option value="{{ $bank['id'] }}" @if (old('banklist') == $bank['id']) selected @endif
                                    @if (!$bank['status']) disabled @endif>
                                    {{ $bank['name'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('bank_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <button type="submit" wire:loading.attr="disabled"
                class="mb-2 me-2 mt-8 w-11/12 rounded-full bg-blue-500 px-5 py-2.5 text-center text-sm font-medium text-white transition-all hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300">Submit</button>
        </form>
    </div>
</div>

@script
    <script>
        $(document).ready(function() {
            $("#loading").attr('wire:loading', true);
        });
    </script>
@endscript
