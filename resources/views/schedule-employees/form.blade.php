<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Sequence Code *</label>
        <input type="text" name="sequence_code" value="{{ old('sequence_code', $scheduleEmployee->sequence_code ?? '') }}" maxlength="4" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        @error('sequence_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Sequence Number *</label>
        <input type="number" name="sequence_number" value="{{ old('sequence_number', $scheduleEmployee->sequence_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        @error('sequence_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Employee Code *</label>
        <input type="text" name="employee_code" value="{{ old('employee_code', $scheduleEmployee->employee_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('employee_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
