@php
    use Carbon\Carbon;
@endphp
<div class="pt-16 pb-32 rounded a4">
    <div class="px-12 py-6">
        <div class="flex flex-col">
            <div class="flex justify-end w-full">
                <img src="{{ asset('logo.png') }}" alt="Blueshark" class="w-16">
            </div>
            <div class="mt-8">
                <h1 class="text-2xl font-bold text-[#2ABFC2] underline">ORDER SUMMARY</h1>
            </div>
            <table class="mt-6 text-sm leading-loose border">
                <tbody>
                    <tr class="border-y">
                        <td class="p-2 w-1/3 font-bold border-x">Model</td>
                        <td class="p-2 w-2/3 border-x">{{ $order->bikes()->pluck('code')->unique()->implode(', ') }}
                        </td>
                    </tr>
                    <tr class="border-y">
                        <td class="p-2 w-1/3 font-bold border-x">Color</td>
                        <td class="p-2 w-2/3 border-x">{{ implode(', ', $order->colour_names) }}</td>
                    </tr>
                    <tr class="border-y">
                        <td class="p-2 w-1/3 font-bold border-x">Contact Person</td>
                        <td class="p-2 w-2/3 border-x">{{ strtoupper($order->customer_name) }}
                            ({{ $order->customer_phone_no }})</td>
                    </tr>
                    <tr class="border-y">
                        <td class="p-2 w-1/3 font-bold border-x">Delivery Address</td>
                        <td class="p-2 w-2/3 border-x">
                            {{ $order->extension?->delivery_address . ', ' . $order->extension?->delivery_state . ', ' . $order->extension?->delivery_postcode }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-8">
                <h1 class="text-2xl font-bold text-[#2ABFC2] underline">BOOKING & SECURITY DEPOSIT</h1>
                <h2 class="text-xl">OFFICIAL RECEIPT</h2>
                <h3 class="text-xl">DATE : {{ Carbon::parse($order->created_at)->format('d M Y') }}</h3>
            </div>
            <table class="mt-6 text-sm leading-loose border">
                <thead>
                    <tr style="background-color: #2ABFC2" class="bg-[#2ABFC2]">
                        <th class="p-2 w-1/3 font-bold border-x">Item Description</th>
                        <th class="p-2 w-1/3 border-x">Qty</th>
                        <th class="p-2 w-1/3 border-x">Amount</th>
                    </tr>
                </thead>
                @foreach ($order->bikes as $bike)
                    <tr class="border-y">
                        <td class="p-2 w-1/3"><span
                                class="font-bold">{{ $bike->name }}</span><br>({{ $bike->code }})</td>
                        <td class="p-2 w-1/3 border-x">{{ $bike->quantity }}</td>
                        <td class="p-2 w-1/3 text-right border-x">RM {{ $bike->total_w_tax }}</td>
                    </tr>
                @endforeach
            </table>
            <table class="mt-6 text-sm leading-loose border">
                <tbody>
                    <tr class="border-y">
                        <td class="p-2 w-2/3 text-right border-x">Subtotal</td>
                        <td class="p-2 w-1/3 text-right border-x">RM {{ $order->total_w_tax }}
                        </td>
                    </tr>
                    @if ($tax_rate && $tax_rate > 0)
                        <tr class="border-y">
                            <td class="p-2 w-2/3 text-right border-x">Service Tax ({{ $tax_rate }}%)
                            </td>
                            <td class="p-2 w-1/3 text-right border-x">RM {{ $order->total_tax }}
                            </td>
                        </tr>
                    @endif
                    <tr class="border-y">
                        <td class="p-2 w-2/3 font-bold text-right border-x">Grand Total
                        </td>
                        <td class="p-2 w-1/3 font-bold text-right border-x">RM {{ $order->total_w_tax }}
                        </td>
                    </tr>
                </tbody>
            </table>
            @if ($order->payments->count() > 0)
                <h1 class="mt-8 text-2xl font-bold text-[#2ABFC2] underline">PAYMENT DETAILS</h1>
                <table class="mt-6 text-sm leading-loose border">
                    <thead>
                        <tr style="background-color: #2ABFC2" class="bg-[#2ABFC2]">
                            <th class="p-2 w-1/3 font-bold border-x">Payment Date</th>
                            <th class="p-2 w-1/3 border-x">Amount Paid</th>
                            <th class="p-2 w-1/3 border-x">Payment Type</th>
                        </tr>
                    </thead>
                    @foreach ($order->payments as $payment)
                        <tr class="border-y">
                            <td class="p-2 w-1/3 border-x">
                                {{ Carbon::parse($payment->created_at)->format('d M Y | H:i') }}
                            </td>
                            <td class="p-2 w-1/3 text-right border-x">RM {{ $payment->amount }}</td>
                            <td class="p-2 w-1/3 border-x">{{ $payment->paymentMode->name }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>
    </div>

    <div class="flex fixed inset-x-0 bottom-0 gap-4 justify-center p-4 w-full bg-white shadow-xl no-print">
        <button onclick="print()" id="print-button"
            style="background:#2ABFC2;border-radius: 0.5rem;display: block;padding:0.625rem 1.25rem;text-align: center; color: #fff;font-weight: 600;font-size: 0.875rem;border:none;font-family: sans-serif"
            class="px-5 py-2.5 font-semibold text-center text-white rounded-lg cursor-pointer">Print Receipt</button>
        <button onclick="window.close()" id="close-button"
            style="border-radius: 0.5rem;display: block;padding:0.625rem 1.25rem;text-align: center; ;font-weight: 600;font-size: 0.875rem;border:none;font-family: sans-serif"
            class="px-5 py-2.5 font-semibold text-center bg-gray-100 rounded-lg cursor-pointer">Close
            (<span id="countdown">10</span>sec)</button>
    </div>
</div>
