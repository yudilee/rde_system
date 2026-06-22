<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Part Number *</label>
        <input type="text" name="part_number" value="{{ old('part_number', $partReplacement->part_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('part_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Description Override</label>
        <input type="text" name="description_override" value="{{ old('description_override', $partReplacement->description_override ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('description_override') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
