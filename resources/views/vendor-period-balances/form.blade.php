<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Vendor Code *</label>
        <input type="text" name="vendor_code" value="{{ old('vendor_code', $vendorPeriodBalance->vendor_code ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('vendor_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Period Year *</label>
        <input type="number" name="period_year" value="{{ old('period_year', $vendorPeriodBalance->period_year ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        @error('period_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Period Month *</label>
        <input type="number" name="period_month" value="{{ old('period_month', $vendorPeriodBalance->period_month ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        @error('period_month') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Balance *</label>
        <input type="number" step="0.01" name="balance" value="{{ old('balance', $vendorPeriodBalance->balance ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        @error('balance') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
