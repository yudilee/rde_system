<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Part Number</label>
        <input type="text" name="part_number" value="{{ old('part_number', $stockDifference->part_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
        @error('part_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">System Qty</label>
        <input type="number" step="0.01" name="system_qty" value="{{ old('system_qty', $stockDifference->system_qty ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('system_qty') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Physical Qty</label>
        <input type="number" step="0.01" name="physical_qty" value="{{ old('physical_qty', $stockDifference->physical_qty ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('physical_qty') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Stock Date</label>
        <input type="date" name="stock_date" value="{{ old('stock_date', $stockDifference->stock_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('stock_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Stock Time</label>
        <input type="text" name="stock_time" value="{{ old('stock_time', $stockDifference->stock_time ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('stock_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
