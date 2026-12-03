<div class="relative">
    @include('livewire.pos.order-wizard-step')
    <div class="min-h-screen w-full rounded-tl-xl bg-white px-12 py-12">
        <div class="flex flex-col space-x-24 sm:flex-row">
            <div class="flex w-1/3 flex-col">
                <h4 class="text-lg font-bold">Search Customer</h4>
                <span class="text-sm text-gray-600">Filter by</span>
                <div class="mt-8">
                    <label for="phone_no_query" class="text-sm">
                        <span class="font-semibold">Phone Number</span>
                        <input type="text" wire:model.live="phone_no_query" placeholder="+601234567890"
                            class="focus:border-primary-500 focus:ring-primary-500 mt-2 block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900">
                        @error('phone_no_query')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
                <div class="mt-8">
                    <label for="customer_name_query" class="text-sm">
                        <span class="font-semibold">Customer Name</span>
                        <input type="text" wire:model.live="customer_name_query" placeholder="Customer Name"
                            class="focus:border-primary-500 focus:ring-primary-500 mt-2 block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900">
                        @error('customer_name_query')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
                <a href="{{ route('filament.admin.resources.customers.create') }}"
                    class="bg-primary-600 mt-8 cursor-pointer rounded-lg px-3 py-2 text-center text-sm font-semibold text-white">
                    Add New Customer
                </a>
            </div>
            <div class="flex w-2/3 flex-col">
                <h4 class="text-lg font-bold">Customer Details</h4>
                <span class="text-sm text-gray-600">Select customer here</span>
                <div class="mt-8 flex min-h-screen flex-col gap-y-6 rounded-t-2xl bg-gray-50 p-6">
                    @if (count($customers))
                        @foreach ($customers as $customer)
                            <div wire:click="selectCustomer({{ $customer['id'] }})"
                                class="group flex cursor-pointer divide-x rounded-xl bg-white px-4 py-2 text-sm shadow transition-all hover:bg-blue-600">
                                <div class="flex w-3/4 flex-col px-2 py-4">
                                    <span class="">{{ $customer['name'] }}</span>
                                </div>
                                <div class="flex w-1/4 flex-col px-2 py-4">
                                    <span class="">{{ $customer['phone_no'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center">
                            <img src="{{ asset('img/empty-state-customers.png') }}" alt="empty-state" class="h-32">
                            <span class="mt-4 font-semibold">No Record</span>
                            <span class="text-sm">Please enter phone and customer name</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
