<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Transaction') }} — {{ $transaction->transaction_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Customer Name --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Customer Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="customer_name"
                               value="{{ old('customer_name', $transaction->customer_name) }}"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                               placeholder="Enter customer name">
                        @error('customer_name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" rows="3"
                                  class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 text-sm
                                         focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                                  placeholder="Enter transaction description">{{ old('description', $transaction->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Amount (₱) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="amount" step="0.01" min="0"
                               value="{{ old('amount', $transaction->amount) }}"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                               placeholder="0.00">
                        @error('amount')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status"
                                class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            @foreach (['pending','completed', 'faled'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $transaction->status) === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Status color indicator --}}
                        <div class="mt-2 flex gap-2 flex-wrap text-xs">
                            <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 font-semibold">Pending</span>
                            <span class="px-2 py-1 rounded-full bg-green-100 text-green-800 font-semibold">Completed</span>
                            <span class="px-2 py-1 rounded-full bg-red-100 text-red-800 font-semibold">Failed</span>
                        </div>

                        @error('status')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition">
                            Update Transaction
                        </button>
                        <a href="{{ route('transactions.index') }}"
                           class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg shadow transition">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>