<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Transaction') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('transactions.update', $transaction) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Fiscal Year -->
                            <div class="mb-4">
                                <label for="fiscal_year_id" class="block text-sm font-medium text-gray-700">
                                    Fiscal Year <span class="text-red-500">*</span>
                                </label>
                                <select name="fiscal_year_id" id="fiscal_year_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('fiscal_year_id') border-red-500 @enderror"
                                    required>
                                    <option value="">Select Fiscal Year</option>
                                    @foreach($fiscal_years as $fy)
                                    <option value="{{ $fy->id }}" {{ old('fiscal_year_id', $transaction->fiscal_year_id) == $fy->id ? 'selected' : '' }}>
                                        {{ $fy->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('fiscal_year_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="mb-4">
                                <label for="category_id" class="block text-sm font-medium text-gray-700">
                                    Category <span class="text-red-500">*</span>
                                </label>
                                <select name="category_id" id="category_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('category_id') border-red-500 @enderror"
                                    required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Transaction Date AD -->
                            <div class="mb-4">
                                <label for="transaction_date_ad" class="block text-sm font-medium text-gray-700">
                                    Transaction Date (AD) <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="transaction_date_ad" id="transaction_date_ad"
                                    value="{{ old('transaction_date_ad', $transaction->transaction_date_ad) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('transaction_date_ad') border-red-500 @enderror"
                                    required>
                                @error('transaction_date_ad')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Transaction Date BS -->
                            <div class="mb-4">
                                <label for="transaction_date_bs" class="block text-sm font-medium text-gray-700">
                                    Transaction Date (BS)
                                </label>
                                <input type="text" name="transaction_date_bs" id="transaction_date_bs"
                                    value="{{ old('transaction_date_bs', $transaction->transaction_date_bs) }}"
                                    placeholder="YYYY-MM-DD"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('transaction_date_bs') border-red-500 @enderror">
                                @error('transaction_date_bs')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Transaction Type -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Transaction Type <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="transaction_type" value="debit"
                                            {{ old('transaction_type', $transaction->transaction_type) === 'debit' ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required>
                                        <span class="ml-2 text-sm text-gray-700">Debit (Payment/Expense)</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="transaction_type" value="credit"
                                            {{ old('transaction_type', $transaction->transaction_type) === 'credit' ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required>
                                        <span class="ml-2 text-sm text-gray-700">Credit (Receipt/Income)</span>
                                    </label>
                                </div>
                                @error('transaction_type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Amount -->
                            <div class="mb-4">
                                <label for="amount" class="block text-sm font-medium text-gray-700">
                                    Amount <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="amount" id="amount"
                                    value="{{ old('amount', $transaction->amount) }}"
                                    step="0.01" min="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('amount') border-red-500 @enderror"
                                    required>
                                @error('amount')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Particulars -->
                        <div class="mb-4">
                            <label for="particulars" class="block text-sm font-medium text-gray-700">
                                Particulars <span class="text-red-500">*</span>
                            </label>
                            <textarea name="particulars" id="particulars" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('particulars') border-red-500 @enderror"
                                required>{{ old('particulars', $transaction->particulars) }}</textarea>
                            @error('particulars')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">Describe the transaction details</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- PAN Bill No -->
                            <div class="mb-4">
                                <label for="pan_bill_no" class="block text-sm font-medium text-gray-700">
                                    PAN Bill No
                                </label>
                                <input type="text" name="pan_bill_no" id="pan_bill_no"
                                    value="{{ old('pan_bill_no', $transaction->pan_bill_no) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('pan_bill_no') border-red-500 @enderror">
                                @error('pan_bill_no')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- EST Bill No -->
                            <div class="mb-4">
                                <label for="est_bill_no" class="block text-sm font-medium text-gray-700">
                                    EST Bill No
                                </label>
                                <input type="text" name="est_bill_no" id="est_bill_no"
                                    value="{{ old('est_bill_no', $transaction->est_bill_no) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('est_bill_no') border-red-500 @enderror">
                                @error('est_bill_no')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-700">
                                        Updating this transaction will recalculate all subsequent balances for this fiscal year.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('transactions.index') }}"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2">
                                Cancel
                            </a>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Transaction
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>