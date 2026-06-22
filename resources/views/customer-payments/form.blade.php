<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Payment Code</label>
        <input type="text" name="payment_code" value="{{ old('payment_code', $customerPayment->payment_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
        @error('payment_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Payment Date</label>
        <input type="date" name="payment_date" value="{{ old('payment_date', $customerPayment->payment_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Customer Code</label>
        <input type="text" name="customer_code" value="{{ old('customer_code', $customerPayment->customer_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Voucher Number</label>
        <input type="text" name="voucher_number" value="{{ old('voucher_number', $customerPayment->voucher_number ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Amount</label>
        <input type="number" step="0.01" name="amount" value="{{ old('amount', $customerPayment->amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <input type="text" name="status" value="{{ old('status', $customerPayment->status ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Reference Payment</label>
        <input type="text" name="reference_payment" value="{{ old('reference_payment', $customerPayment->reference_payment ?? '') }}" maxlength="50" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $customerPayment->notes ?? '') }}</textarea>
    </div>
</div>
