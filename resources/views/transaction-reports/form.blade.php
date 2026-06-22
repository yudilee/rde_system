<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Transaction Type3</label>
        <input type="text" name="transaction_type3" value="{{ old('transaction_type3', $transactionReport->transaction_type3 ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('transaction_type3') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Voucher Number *</label>
        <input type="text" name="voucher_number" value="{{ old('voucher_number', $transactionReport->voucher_number ?? '') }}" maxlength="30" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('voucher_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Voucher Date</label>
        <input type="date" name="voucher_date" value="{{ old('voucher_date', $transactionReport->voucher_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Reference Voucher</label>
        <input type="text" name="reference_voucher" value="{{ old('reference_voucher', $transactionReport->reference_voucher ?? '') }}" maxlength="30" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Vendor Code</label>
        <input type="text" name="vendor_code" value="{{ old('vendor_code', $transactionReport->vendor_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Vendor Name</label>
        <input type="text" name="vendor_name" value="{{ old('vendor_name', $transactionReport->vendor_name ?? '') }}" maxlength="100" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Number</label>
        <input type="text" name="job_number" value="{{ old('job_number', $transactionReport->job_number ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Type</label>
        <input type="text" name="job_type" value="{{ old('job_type', $transactionReport->job_type ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Unit</label>
        <input type="number" step="1" name="job_unit" value="{{ old('job_unit', $transactionReport->job_unit ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Sparepart Amount</label>
        <input type="number" step="0.01" name="sparepart_amount" value="{{ old('sparepart_amount', $transactionReport->sparepart_amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Tax Type</label>
        <input type="text" name="tax_type" value="{{ old('tax_type', $transactionReport->tax_type ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Tax Amount</label>
        <input type="number" step="0.01" name="tax_amount" value="{{ old('tax_amount', $transactionReport->tax_amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Total Amount</label>
        <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $transactionReport->total_amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <input type="text" name="status" value="{{ old('status', $transactionReport->status ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Operator Code</label>
        <input type="text" name="operator_code" value="{{ old('operator_code', $transactionReport->operator_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $transactionReport->notes ?? '') }}</textarea>
    </div>
</div>
