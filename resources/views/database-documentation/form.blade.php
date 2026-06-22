<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">File Name</label>
        <input type="text" name="file_name" value="{{ old('file_name', $databaseDocumentation->file_name ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Field Name</label>
        <input type="text" name="field_name" value="{{ old('field_name', $databaseDocumentation->field_name ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Sequence</label>
        <input type="number" step="1" name="sequence" value="{{ old('sequence', $databaseDocumentation->sequence ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Field Type</label>
        <input type="text" name="field_type" value="{{ old('field_type', $databaseDocumentation->field_type ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Field Length</label>
        <input type="number" step="1" name="field_length" value="{{ old('field_length', $databaseDocumentation->field_length ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Field Decimals</label>
        <input type="number" step="1" name="field_decimals" value="{{ old('field_decimals', $databaseDocumentation->field_decimals ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">File Name 2</label>
        <input type="text" name="file_name2" value="{{ old('file_name2', $databaseDocumentation->file_name2 ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Field Name 2</label>
        <input type="text" name="field_name2" value="{{ old('field_name2', $databaseDocumentation->field_name2 ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <input type="text" name="status" value="{{ old('status', $databaseDocumentation->status ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $databaseDocumentation->notes ?? '') }}</textarea>
    </div>
</div>
