<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Requisition Number</label>
        <input type="text" name="requisition_number" value="{{ old('requisition_number', $requisitionOrder->requisition_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('requisition_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Purchase Order Number</label>
        <input type="text" name="purchase_order_number" value="{{ old('purchase_order_number', $requisitionOrder->purchase_order_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('purchase_order_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Part Number</label>
        <input type="text" name="part_number" value="{{ old('part_number', $requisitionOrder->part_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('part_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Quantity Ordered</label>
        <input type="number" step="0.01" name="quantity_ordered" value="{{ old('quantity_ordered', $requisitionOrder->quantity_ordered ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('quantity_ordered')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>
