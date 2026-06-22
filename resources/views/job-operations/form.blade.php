<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Description Code *</label>
        <input type="text" name="job_description_code" value="{{ old('job_description_code', $jobOperation->job_description_code ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('job_description_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Sequence Number</label>
        <input type="number" name="sequence_number" value="{{ old('sequence_number', $jobOperation->sequence_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('sequence_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Operation Code *</label>
        <input type="text" name="operation_code" value="{{ old('operation_code', $jobOperation->operation_code ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('operation_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Work Hours</label>
        <input type="number" step="0.5" name="work_hours" value="{{ old('work_hours', $jobOperation->work_hours ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('work_hours') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
