<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Part Number *</label>
        <input type="text" name="part_number" value="{{ old('part_number', $part->part_number ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('part_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Description *</label>
        <input type="text" name="description" value="{{ old('description', $part->description ?? '') }}" maxlength="25" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Unit</label>
        <input type="text" name="unit" value="{{ old('unit', $part->unit ?? '') }}" maxlength="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Location</label>
        <input type="text" name="location" value="{{ old('location', $part->location ?? '') }}" maxlength="8" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Account Code</label>
        <input type="text" name="account_code" value="{{ old('account_code', $part->account_code ?? '') }}" maxlength="8" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status Flags</label>
        <input type="text" name="status_flags" value="{{ old('status_flags', $part->status_flags ?? '') }}" maxlength="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Stock Qty</label>
        <input type="number" step="0.01" name="stock_qty" value="{{ old('stock_qty', $part->stock_qty ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Min Stock</label>
        <input type="number" step="0.01" name="min_stock" value="{{ old('min_stock', $part->min_stock ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Max Stock</label>
        <input type="number" step="0.01" name="max_stock" value="{{ old('max_stock', $part->max_stock ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Avg Cost</label>
        <input type="number" step="0.01" name="avg_cost" value="{{ old('avg_cost', $part->avg_cost ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Last Cost</label>
        <input type="number" step="0.01" name="last_cost" value="{{ old('last_cost', $part->last_cost ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Sales Price</label>
        <input type="number" step="0.01" name="sales_price" value="{{ old('sales_price', $part->sales_price ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Profit Percent</label>
        <input type="number" step="0.01" name="profit_percent" value="{{ old('profit_percent', $part->profit_percent ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div class="md:col-span-2">
        <h4 class="font-medium text-gray-700 mb-2 mt-4 border-t pt-4">Vendor Prices</h4>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Vendor 1 Code</label>
        <input type="text" name="vendor1_code" value="{{ old('vendor1_code', $part->vendor1_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Price 1</label>
        <input type="number" step="0.01" name="price1" value="{{ old('price1', $part->price1 ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Vendor 2 Code</label>
        <input type="text" name="vendor2_code" value="{{ old('vendor2_code', $part->vendor2_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Price 2</label>
        <input type="number" step="0.01" name="price2" value="{{ old('price2', $part->price2 ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Vendor 3 Code</label>
        <input type="text" name="vendor3_code" value="{{ old('vendor3_code', $part->vendor3_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Price 3</label>
        <input type="number" step="0.01" name="price3" value="{{ old('price3', $part->price3 ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    
    <div class="md:col-span-2 mt-6 border-t pt-4" x-data="{
        conversions: {{ json_encode(old('uom_conversions', isset($part) ? $part->uomConversions->map(fn($c) => ['uom' => $c->uom, 'conversion_factor' => (float)$c->conversion_factor])->toArray() : [])) }}
    }">
        <div class="flex justify-between items-center mb-4">
            <h4 class="font-medium text-gray-700">UOM Conversions</h4>
            <button type="button" @click="conversions.push({ uom: '', conversion_factor: 1.0 })" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm font-semibold">
                Add Conversion UOM
            </button>
        </div>
        
        <div class="space-y-2">
            <template x-for="(conv, index) in conversions" :key="index">
                <div class="flex items-center gap-4 bg-gray-50 p-3 rounded border">
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-gray-500 uppercase">UOM (e.g. BOX, PACK)</label>
                        <input type="text" :name="'uom_conversions[' + index + '][uom]'" x-model="conv.uom" class="mt-1 block w-full rounded border-gray-300 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 uppercase" required>
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-gray-500 uppercase">Conversion Factor</label>
                        <input type="number" step="0.0001" min="0.0001" :name="'uom_conversions[' + index + '][conversion_factor]'" x-model="conv.conversion_factor" class="mt-1 block w-full rounded border-gray-300 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <div class="pt-5">
                        <button type="button" @click="conversions.splice(index, 1)" class="text-red-500 hover:text-red-700 font-bold px-2 py-1">
                            Remove
                        </button>
                    </div>
                </div>
            </template>
            <div x-show="conversions.length === 0" class="text-sm text-gray-500 text-center py-4 bg-gray-50 rounded border border-dashed">
                No alternate UOM conversions defined.
            </div>
        </div>
    </div>
</div>
