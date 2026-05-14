<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Report Detail') }} — {{ $report->transaction_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">

                <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Transaction Summary</h3>
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold">
                        Completed
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Transaction Number</p>
                        <p class="font-semibold text-gray-800 dark:text-white font-mono">{{ $report->transaction_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Customer Name</p>
                        <p class="font-semibold text-gray-800 dark:text-white">{{ $report->customer_name }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-500 dark:text-gray-400">Description</p>
                        <p class="font-semibold text-gray-800 dark:text-white">{{ $report->description }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Amount</p>
                        <p class="font-bold text-green-600 text-xl">₱{{ number_format($report->amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Completed At</p>
                        <p class="font-semibold text-gray-800 dark:text-white">{{ $report->completed_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>

                <div class="pt-4">
                    <a href="{{ route('reports.index') }}"
                       class="inline-block px-5 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg shadow transition">
                        ← Back to Reports
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>