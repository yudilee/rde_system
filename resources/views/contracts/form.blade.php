<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Contract Number *</label>
        <input type="text" name="contract_number" value="{{ old('contract_number', $contract->contract_number ?? '') }}" maxlength="6" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('contract_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Contract Name</label>
        <input type="text" name="contract_name" value="{{ old('contract_name', $contract->contract_name ?? '') }}" maxlength="30" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Contract Date</label>
        <input type="date" name="contract_date" value="{{ old('contract_date', $contract->contract_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Finish Date</label>
        <input type="date" name="finish_date" value="{{ old('finish_date', $contract->finish_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Sales Amount</label>
        <input type="number" step="0.01" name="sales_amount" value="{{ old('sales_amount', $contract->sales_amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Sales Code</label>
        <input type="text" name="sales_code" value="{{ old('sales_code', $contract->sales_code ?? '') }}" maxlength="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Customer Code</label>
        <input type="text" name="customer_code" value="{{ old('customer_code', $contract->customer_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Customer Name</label>
        <input type="text" name="customer_name" value="{{ old('customer_name', $contract->customer_name ?? '') }}" maxlength="25" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Customer Address</label>
        <input type="text" name="customer_address" value="{{ old('customer_address', $contract->customer_address ?? '') }}" maxlength="30" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Customer City</label>
        <input type="text" name="customer_city" value="{{ old('customer_city', $contract->customer_city ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <input type="text" name="status" value="{{ old('status', $contract->status ?? '') }}" maxlength="1" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Payment Notes</label>
        <textarea name="payment_notes" rows="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('payment_notes', $contract->payment_notes ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Delivery Notes</label>
        <textarea name="delivery_notes" rows="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('delivery_notes', $contract->delivery_notes ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $contract->notes ?? '') }}</textarea>
    </div>
</div>
