<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Number *</label>
        <select name="job_number" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            <option value="">Select Job Order</option>
            @foreach($jobOrders as $jo)
            <option value="{{ $jo->job_number }}" {{ old('job_number', $jobUnit->job_number ?? '') == $jo->job_number ? 'selected' : '' }}>{{ $jo->job_number }} - {{ $jo->customer_name ?? '' }}</option>
            @endforeach
        </select>
        @error('job_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Type</label>
        <input type="text" name="job_type" value="{{ old('job_type', $jobUnit->job_type ?? '') }}" maxlength="1" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('job_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Unit Number *</label>
        <input type="number" name="unit_number" value="{{ old('unit_number', $jobUnit->unit_number ?? '') }}" min="1" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        @error('unit_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            <option value="W" {{ old('status', $jobUnit->status ?? 'W') == 'W' ? 'selected' : '' }}>W - Waiting</option>
            <option value="P" {{ old('status', $jobUnit->status ?? 'W') == 'P' ? 'selected' : '' }}>P - Progress</option>
            <option value="F" {{ old('status', $jobUnit->status ?? 'W') == 'F' ? 'selected' : '' }}>F - Finished</option>
        </select>
        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Operation Code</label>
        <input type="text" name="operation_code" value="{{ old('operation_code', $jobUnit->operation_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('operation_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Operation Description</label>
        <input type="text" name="operation_description" value="{{ old('operation_description', $jobUnit->operation_description ?? '') }}" maxlength="100" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('operation_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Last Operation Date</label>
        <input type="date" name="last_operation_date" value="{{ old('last_operation_date', $jobUnit->last_operation_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('last_operation_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Finish Date</label>
        <input type="date" name="finish_date" value="{{ old('finish_date', $jobUnit->finish_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('finish_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Actual Delivery Date</label>
        <input type="date" name="actual_delivery_date" value="{{ old('actual_delivery_date', $jobUnit->actual_delivery_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('actual_delivery_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $jobUnit->notes ?? '') }}</textarea>
        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
