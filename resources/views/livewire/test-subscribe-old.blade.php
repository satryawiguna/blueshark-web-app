<div>
    <div class="container mx-auto p-4">
        <h1 class="mb-4 text-2xl font-bold">Test Subscribe Page</h1>
        <form wire:submit.prevent="submit" class="space-y-4">
            <div class="mb-5">
                <label class="mb-1 block text-sm font-medium">User ID</label>
                <input type="number" wire:model.defer="user_id" class="w-full rounded border px-3 py-2"
                    placeholder="e.g. 123" />
                @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="mb-1 block text-sm font-medium">Bill Code</label>
                <input type="text" wire:model.defer="bill_code" class="w-full rounded border px-3 py-2"
                    placeholder="e.g. ABC123" />
                @error('bill_code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="mb-1 block text-sm font-medium">Bank</label>
                <select wire:model.defer="bank_id" class="w-full rounded border px-3 py-2">
                    <option value="">Select a bank</option>
                    @foreach ($bank_list as $bank)
                        <option value="{{ $bank['id'] }}">{{ $bank['name'] }}</option>
                    @endforeach
                </select>
                @error('bank_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="mb-1 block text-sm font-medium">Document Type</label>
                <select wire:model.defer="document_type" class="w-full rounded border px-3 py-2">
                    <option value="">Select document type</option>
                    <option value="1">New IC Number</option>
                    <option value="2">Old IC Number</option>
                    <option value="3">Passport number</option>
                    <option value="4">Business Registration</option>
                    <option value="5">Others</option>
                </select>
                @error('document_type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="mb-1 block text-sm font-medium">Document Number</label>
                <input type="text" wire:model.defer="document_number" class="w-full rounded border px-3 py-2"
                    placeholder="e.g. 12345678" />
                @error('document_number')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="button" wire:click="subscribe" wire:loading.attr="disabled">
                    Continue
                </button>
            </div>
        </form>
    </div>
</div>
