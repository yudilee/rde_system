<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Type</label>
        <input type="text" name="type" value="{{ old('type', $otherTransaction->type ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Voucher Number</label>
        <input type="text" name="voucher_number" value="{{ old('voucher_number', $otherTransaction->voucher_number ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Voucher Date</label>
        <input type="date" name="voucher_date" value="{{ old('voucher_date', $otherTransaction->voucher_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Payment Code</label>
        <input type="text" name="payment_code" value="{{ old('payment_code', $otherTransaction->payment_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Payment Date</label>
        <input type="date" name="payment_date" value="{{ old('payment_date', $otherTransaction->payment_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Vendor Code</label>
        <input type="text" name="vendor_code" value="{{ old('vendor_code', $otherTransaction->vendor_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Amount</label>
        <input type="number" step="0.01" name="amount" value="{{ old('amount', $otherTransaction->amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $otherTransaction->notes ?? '') }}</textarea>
    </div>
</div>
