<div class="relative">
    @include('livewire.pos.order-wizard-step')
    <div class="min-h-screen w-full rounded-tl-xl bg-white px-12 py-12">
        <div class="flex flex-col space-x-12 sm:flex-row">
            <div class="flex w-1/2 flex-col">
                <h4 class="text-lg font-bold">Select Product</h4>
                <span class="text-sm text-gray-600">Select Products here</span>
                <x-filament::input.wrapper suffix-icon="heroicon-o-magnifying-glass" suffix-icon-color="primary"
                    class="mt-8">
                    <x-filament::input type="text" wire:model="search" placeholder="Search Product" />
                </x-filament::input.wrapper>
                <div class="my-8 grid grid-cols-3 gap-4">
                    @if (count($products) > 0)
                        @foreach ($products as $key => $product)
                            <div class="flex w-full cursor-pointer flex-col items-center justify-center gap-3">
                                <div class="flex h-40 w-40 items-center justify-center rounded-xl bg-gray-100 p-4">
                                    <img src="{{ asset($product['images'][0]['image_path']) }}"
                                        alt="{{ $product['name'] }}" class="h-36 w-36">
                                </div>
                                <p class="text-center text-sm font-semibold">{{ $product['name'] }}</p>
                            </div>
                        @endforeach
                    @else
                        <p class="col-span-full text-center font-semibold">No products found</p>
                    @endif
                </div>
            </div>
            <div class="flex w-1/2 flex-col">
                <h4 class="text-lg font-bold">Payment Details</h4>
                <div class="flex gap-x-2">
                    <span class="truncate text-sm text-gray-600">Nurul Maisarah Puteri Kayangan</span>
                    <span class="text-sm text-gray-600">(+601234567865)</span>
                </div>
                <div class="mt-8 flex min-h-screen flex-col gap-y-6 rounded-t-2xl bg-gray-50 p-6">
                    <div class="flex flex-col rounded-xl bg-white">
                        <div class="flex flex-col justify-between gap-2 px-4 py-2 lg:flex-row lg:items-center">
                            <p class="text-sm font-semibold">Product 1</p>
                            <div class="flex w-1/2 overflow-hidden rounded-lg">
                                <div class="flex w-1/2 items-center justify-between gap-x-1 bg-gray-50 p-1">
                                    <div
                                        class="bg-primary-600 flex h-6 w-6 cursor-pointer items-center justify-center rounded-full p-2 text-white">
                                        <span class="font-semibold">+</span>
                                    </div>
                                    <input type="number" value="1"
                                        class="w-12 border-none bg-transparent text-center outline-none focus:ring-0" />
                                    <div
                                        class="bg-primary-600 flex h-6 w-6 cursor-pointer items-center justify-center rounded-full p-2 text-white">
                                        <span class="font-semibold">-</span>
                                    </div>
                                </div>
                                <div class="bg-primary-600 flex w-1/2 items-center justify-center gap-x-1 p-1">
                                    <span class="text-sm font-semibold text-white">RM 100.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
