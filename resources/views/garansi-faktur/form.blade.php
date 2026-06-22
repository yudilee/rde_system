<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Faktur Code</label>
        <input type="text" name="faktur_code" value="{{ old('faktur_code', $garansiFaktur->faktur_code ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('faktur_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Customer Code</label>
        <input type="text" name="customer_code" value="{{ old('customer_code', $garansiFaktur->customer_code ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('customer_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Bank Note</label>
        <input type="text" name="bank_note" value="{{ old('bank_note', $garansiFaktur->bank_note ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('bank_note') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Giro Number</label>
        <input type="text" name="giro_number" value="{{ old('giro_number', $garansiFaktur->giro_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('giro_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Entry Date</label>
        <input type="date" name="entry_date" value="{{ old('entry_date', $garansiFaktur->entry_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('entry_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Clear Date</label>
        <input type="date" name="clear_date" value="{{ old('clear_date', $garansiFaktur->clear_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('clear_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Amount</label>
        <input type="number" step="0.01" name="amount" value="{{ old('amount', $garansiFaktur->amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Payment Status</label>
        <input type="text" name="payment_status" value="{{ old('payment_status', $garansiFaktur->payment_status ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('payment_status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
