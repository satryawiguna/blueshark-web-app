@php
    use Carbon\Carbon;
@endphp
<div class="a4">
    <div class="pb-32 rounded">
        <div class="flex justify-between">
            <div class="w-3/4">
                <div
                    class="trapezoid-left -mr-16 bg-gradient-to-tr from-[#2D8ACA] from-40% to-[#741F4C] py-6 pl-4 pr-12">
                    <img src="{{ asset('blueshark-login-logo.png') }}" alt="Blueshark Logo" class="mb-6 w-72">
                    <h1 class="text-sm font-bold tracking-wide text-white">ORDER DATE</h1>
                    <h2 class="text-xs text-white">
                        {{ Carbon::parse($order->created_at)->format('d M Y') }}</h2>
                </div>
                {{-- <div class="absolute left-4 pr-12 w-full bg-black trapezoid-left -z-10">
                    <img src="{{ asset('blueshark-login-logo.png') }}" alt="Blueshark Logo" class="w-64">
                </div> --}}
            </div>
            <div class="mt-auto w-1/2">
                <div class="flex justify-center items-center py-6 pr-8 pl-12 bg-black trapezoid-right">
                    <h1 class="text-4xl font-bold text-white">INVOICE</h1>
                </div>
                {{-- <div class="absolute left-4 pr-12 w-full bg-black trapezoid-left -z-10">
                    <img src="{{ asset('blueshark-login-logo.png') }}" alt="Blueshark Logo" class="w-64">
                </div> --}}
            </div>
        </div>
        <div class="px-12 py-6">
            <div class="flex flex-col">
                <div class="mt-8 mb-4">
                    <h1 class="text-base font-semibold text-[#741F4C]">ORDER SUMMARY</h1>
                </div>
                <div class="flex gap-x-24 w-full">
                    <p class="tracking-wide text-neutral-900">
                        <span class="text-lg">Model :</span>
                        <br>
                        <span class="text-4xl font-bold">SOLO 1C</span>
                    </p>
                    <div class="">
                        <ul class="list-disc text-sm marker:text-[#2D8ACA]">
                            <li>
                                <span class="font-light text-gray-600">Colour: </span> <span class="font-semibold">
                                    @if ($order->colour_names)
                                        {{ implode(', ', $order->colour_names) }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </li>
                            <li>
                                <span class="font-light text-gray-600">Contact Person: </span> <span
                                    class="font-semibold">{{ strtoupper($order->customer_name) }} |
                                    {{ $order->customer_phone_no }}</span>
                            </li>
                            <li>
                                <span class="font-light text-gray-600">Delivery Address: </span> <span
                                    class="font-semibold">
                                    @if ($order->extension?->delivery_address)
                                        {{ $order->extension?->delivery_address . ', ' . $order->extension?->delivery_state . ', ' . $order->extension?->delivery_postcode }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="flex flex-col">
                <div class="mt-12 mb-4">
                    <h1 class="text-base font-semibold text-[#741F4C]">BOOKING & SECURITY DEPOSIT</h1>
                </div>
                <table class="table overflow-hidden text-sm leading-loose rounded-xl border border-white">
                    <thead>
                        <tr style="background-color: #2D8ACA" class="bg-[#2D8ACA]">
                            <th class="p-2 w-3/4 font-bold text-white">Item Description</th>
                            <th class="p-2 w-1/4 text-white bg-black">Qty</th>
                            <th class="p-2 w-1/4 text-white bg-black">Amount</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($order->bikes as $bike)
                            <tr class="">
                                <td class="p-2"><span
                                        class="font-bold">{{ $bike->name }}</span><br>({{ $bike->code }})</td>
                                <td class="p-2 font-bold text-center">{{ $bike->quantity }} Pcs</td>
                                <td class="p-2 font-bold text-center whitespace-nowrap">RM {{ $bike->total_w_tax }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="">
                            <td class="bg-[#2D8ACA] px-2 py-1 text-white">
                            </td>
                            <td class="whitespace-nowrap bg-[#2D8ACA] px-2 py-1 text-right font-bold text-white">Sub
                                Total
                                (Excluding SST) :
                            </td>
                            <td class="whitespace-nowrap bg-[#2D8ACA] px-2 py-1 text-center font-bold text-white">RM
                                {{ $order->total_w_tax }}
                            </td>
                        </tr>
                        {{-- @if ($tax_rate && $tax_rate > 0) --}}
                        <tr class="">
                            <td class="bg-[#2D8ACA] px-2 py-1 text-white">
                            </td>
                            <td class="whitespace-nowrap bg-[#2D8ACA] px-2 py-1 text-right font-bold text-white">
                                {{-- Service Tax @ {{ $tax_rate }}% : --}}
                                Service Tax @8% :
                            </td>
                            <td class="whitespace-nowrap bg-[#2D8ACA] px-2 py-1 text-center font-bold text-white">
                                {{-- {{ $order->total_tax > 0 ? 'RM' . $order->total_tax : '-' }} --}}
                                RM 0.00
                            </td>
                        </tr>
                        {{-- @endif --}}
                        <tr class="">
                            <td class="p-2 text-white bg-black">
                            </td>
                            <td class="p-2 text-lg font-bold text-right text-white whitespace-nowrap bg-black">TOTAL
                                PAYABLE
                                <span class="inline-block -my-2 font-light">|</span>
                            </td>
                            <td class="p-2 text-lg font-bold text-center text-white whitespace-nowrap bg-black">RM
                                {{ $order->total_w_tax }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                {{-- @if ($order->payments->count() > 0)
                    <h1 class="mt-8 text-2xl font-bold text-[#2ABFC2] underline">PAYMENT DETAILS</h1>
                    <table class="mt-6 text-sm leading-loose border">
                        <thead>
                            <tr style="background-color: #2ABFC2" class="bg-[#2ABFC2]">
                                <th class="p-2 w-1/3 font-bold">Payment Date</th>
                                <th class="p-2 w-1/3">Amount Paid</th>
                                <th class="p-2 w-1/3">Payment Type</th>
                            </tr>
                        </thead>
                        @foreach ($order->payments as $payment)
                            <tr class="border-y">
                                <td class="p-2 w-1/3">
                                    {{ Carbon::parse($payment->created_at)->format('d M Y | H:i') }}
                                </td>
                                <td class="p-2 w-1/3 text-right">RM {{ $payment->amount }}</td>
                                <td class="p-2 w-1/3">{{ $payment->paymentMode->name }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif --}}
            </div>
        </div>
    </div>
    <div class="flex relative items-end mt-24">
        <div
            class="overflow-hidden absolute z-10 py-6 pr-12 pl-4 w-1/2 rounded-tr-full trapezoid-bottom-left bg-neutral-900">
            <p class="text-white">
                <span class="inline-block mb-2 text-sm font-bold">Terms & Conditions / Note :</span>
                <br>
                <span class="inline-block text-xs">The invoice has been generated for the following services
                    provided on terms agreed beforehand.</span>
            </p>
        </div>
        <div class="absolute h-8 w-full bg-[#2D8ACA]"></div>
    </div>
</div>
