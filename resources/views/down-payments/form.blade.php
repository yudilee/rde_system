<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Payment Code</label>
        <input type="text" name="payment_code" value="{{ old('payment_code', $downPayment->payment_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
        @error('payment_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Payment Date</label>
        <input type="date" name="payment_date" value="{{ old('payment_date', $downPayment->payment_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Contract Number</label>
        <input type="text" name="contract_number" value="{{ old('contract_number', $downPayment->contract_number ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Voucher Number</label>
        <input type="text" name="voucher_number" value="{{ old('voucher_number', $downPayment->voucher_number ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Vendor Code</label>
        <input type="text" name="vendor_code" value="{{ old('vendor_code', $downPayment->vendor_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Amount</label>
        <input type="number" step="0.01" name="amount" value="{{ old('amount', $downPayment->amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Tax Amount</label>
        <input type="number" step="0.01" name="tax_amount" value="{{ old('tax_amount', $downPayment->tax_amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Tax Voucher</label>
        <input type="text" name="tax_voucher" value="{{ old('tax_voucher', $downPayment->tax_voucher ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Reference Payment</label>
        <input type="text" name="reference_payment" value="{{ old('reference_payment', $downPayment->reference_payment ?? '') }}" maxlength="50" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
</div>
