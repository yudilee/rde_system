<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Proforma Number *</label>
        <input type="text" name="proforma_number" value="{{ old('proforma_number', $proforma->proforma_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('proforma_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Description Code</label>
        <input type="text" name="job_description_code" value="{{ old('job_description_code', $proforma->job_description_code ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Price Unit</label>
        <input type="text" name="price_unit" value="{{ old('price_unit', $proforma->price_unit ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Num Units</label>
        <input type="number" name="num_units" value="{{ old('num_units', $proforma->num_units ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <input type="text" name="status" value="{{ old('status', $proforma->status ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Total Sparepart</label>
        <input type="number" step="0.01" name="total_sparepart" value="{{ old('total_sparepart', $proforma->total_sparepart ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Total Labor</label>
        <input type="number" step="0.01" name="total_labor" value="{{ old('total_labor', $proforma->total_labor ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Total Overhead</label>
        <input type="number" step="0.01" name="total_overhead" value="{{ old('total_overhead', $proforma->total_overhead ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Total Profit</label>
        <input type="number" step="0.01" name="total_profit" value="{{ old('total_profit', $proforma->total_profit ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Grand Total</label>
        <input type="number" step="0.01" name="grand_total" value="{{ old('grand_total', $proforma->grand_total ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Number</label>
        <input type="text" name="job_number" value="{{ old('job_number', $proforma->job_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Type</label>
        <input type="text" name="job_type" value="{{ old('job_type', $proforma->job_type ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description', $proforma->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
