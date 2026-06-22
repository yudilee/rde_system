<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Number</label>
        <input type="text" name="job_number" value="{{ old('job_number', $jobDetail->job_number ?? '') }}" maxlength="5" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
        @error('job_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Type</label>
        <input type="text" name="job_type" value="{{ old('job_type', $jobDetail->job_type ?? '') }}" maxlength="1" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('job_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Job Unit</label>
        <input type="number" step="1" name="job_unit" value="{{ old('job_unit', $jobDetail->job_unit ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('job_unit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Chassis</label>
        <input type="text" name="chassis" value="{{ old('chassis', $jobDetail->chassis ?? '') }}" maxlength="25" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('chassis') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Engineer</label>
        <input type="text" name="engineer" value="{{ old('engineer', $jobDetail->engineer ?? '') }}" maxlength="25" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('engineer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Police Number</label>
        <input type="text" name="police_number" value="{{ old('police_number', $jobDetail->police_number ?? '') }}" maxlength="15" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
        @error('police_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Product</label>
        <input type="text" name="product" value="{{ old('product', $jobDetail->product ?? '') }}" maxlength="15" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Received By</label>
        <input type="text" name="received_by" value="{{ old('received_by', $jobDetail->received_by ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('received_by') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <input type="text" name="status" value="{{ old('status', $jobDetail->status ?? '') }}" maxlength="1" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Status 2</label>
        <input type="text" name="status2" value="{{ old('status2', $jobDetail->status2 ?? '') }}" maxlength="1" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('status2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <h4 class="font-medium text-gray-700 mb-2 mt-4 border-t pt-4">Cost Breakdown</h4>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Cost 0</label>
        <input type="number" step="0.01" name="cost0" value="{{ old('cost0', $jobDetail->cost0 ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('cost0') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Cost 1</label>
        <input type="number" step="0.01" name="cost1" value="{{ old('cost1', $jobDetail->cost1 ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('cost1') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Cost 2</label>
        <input type="number" step="0.01" name="cost2" value="{{ old('cost2', $jobDetail->cost2 ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('cost2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Cost 3</label>
        <input type="number" step="0.01" name="cost3" value="{{ old('cost3', $jobDetail->cost3 ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('cost3') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Total Cost</label>
        <input type="number" step="0.01" name="total_cost" value="{{ old('total_cost', $jobDetail->total_cost ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('total_cost') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <h4 class="font-medium text-gray-700 mb-2 mt-4 border-t pt-4">Operation</h4>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Finish Code</label>
        <input type="text" name="finish_code" value="{{ old('finish_code', $jobDetail->finish_code ?? '') }}" maxlength="6" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('finish_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Delivery Code</label>
        <input type="text" name="delivery_code" value="{{ old('delivery_code', $jobDetail->delivery_code ?? '') }}" maxlength="6" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('delivery_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Operation Code</label>
        <input type="text" name="operation_code" value="{{ old('operation_code', $jobDetail->operation_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
        @error('operation_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Operation Description</label>
        <input type="text" name="operation_desc" value="{{ old('operation_desc', $jobDetail->operation_desc ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('operation_desc') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Last Operation Time</label>
        <input type="text" name="last_operation_time" value="{{ old('last_operation_time', $jobDetail->last_operation_time ?? '') }}" maxlength="8" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('last_operation_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <h4 class="font-medium text-gray-700 mb-2 mt-4 border-t pt-4">Dates</h4>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Receive Date</label>
        <input type="date" name="receive_date" value="{{ old('receive_date', $jobDetail->receive_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('receive_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Finish Date</label>
        <input type="date" name="finish_date" value="{{ old('finish_date', $jobDetail->finish_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('finish_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Delivery Date</label>
        <input type="date" name="delivery_date" value="{{ old('delivery_date', $jobDetail->delivery_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('delivery_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">ACC Date</label>
        <input type="date" name="acc_date" value="{{ old('acc_date', $jobDetail->acc_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('acc_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Actual Date</label>
        <input type="date" name="actual_date" value="{{ old('actual_date', $jobDetail->actual_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('actual_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Last Operation Date</label>
        <input type="date" name="last_operation_date" value="{{ old('last_operation_date', $jobDetail->last_operation_date?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('last_operation_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $jobDetail->notes ?? '') }}</textarea>
        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
