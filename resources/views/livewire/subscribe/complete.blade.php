{{-- resources/views/livewire/subscribe/battery/complete.blade.php --}}

<div class="min-h-screen flex items-center justify-center px-4 bg-gray-100 dark:bg-gray-900 transition-colors duration-300">
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-8 max-w-2xl w-full transition-colors duration-300">
        
        {{-- Logo --}}
        <div class="flex justify-center mb-6">
            <img src="{{ secure_asset('logo.png') }}" alt="Logo" class="h-16 w-auto">
        </div>

        {{-- Title --}}
        <h1 class="text-2xl font-bold text-green-600 dark:text-green-400 text-center mb-6">
            ✅ Subscription Completed
        </h1>

        {{-- Summary --}}
        <p class="text-gray-700 dark:text-gray-300 text-center mb-6">
            Your subscription has been successfully activated.  
            Below are the details of your subscription:
        </p>

        {{-- Details Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <tr>
                        <td class="py-3 font-medium text-gray-600 dark:text-gray-400">Subscription Code</td>
                        <td class="py-3 text-gray-800 dark:text-gray-200">{{ $subscription->code }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-medium text-gray-600 dark:text-gray-400">Subscription Name</td>
                        <td class="py-3 text-gray-800 dark:text-gray-200">{{ $subscription->bill_name }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-medium text-gray-600 dark:text-gray-400">Description</td>
                        <td class="py-3 text-gray-800 dark:text-gray-200">{{ $subscription->bill_description }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-medium text-gray-600 dark:text-gray-400">Amount</td>
                        <td class="py-3 text-gray-800 dark:text-gray-200">RM {{ number_format($subscription->bill_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-medium text-gray-600 dark:text-gray-400">Frequency</td>
                        <td class="py-3 text-gray-800 dark:text-gray-200">{{ ucfirst($subscription->bill_frequency) }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-medium text-gray-600 dark:text-gray-400">Start Date</td>
                        <td class="py-3 text-gray-800 dark:text-gray-200">{{ $subscription->bill_start_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-medium text-gray-600 dark:text-gray-400">Next Renewal Date</td>
                        <td class="py-3 text-gray-800 dark:text-gray-200">{{ $subscription->bill_start_at->copy()->addMonthNoOverflow()->startOfMonth()->format('d M Y') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Copy URL Button --}}
        <div class="mt-8 flex justify-center">
            <button
                @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                x-data="{ copied: false }"
                :class="copied ? 'bg-green-200 text-green-700 dark:bg-green-700 dark:text-green-200' : 'bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'"
                class="ml-2 align-middle text-base px-3 py-2 rounded-lg transition duration-150"
                x-text="copied ? 'Copied!' : 'Click here to copy this URL for future reference'"
            ></button>
        </div>
    </div>
</div>
