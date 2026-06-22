<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Detail: {{ $jobDetail->job_number }}-{{ $jobDetail->job_type }}-{{ $jobDetail->job_unit }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('job-details.edit', $jobDetail) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('job-details.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Job Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Job Number</span><p class="font-mono font-semibold">{{ $jobDetail->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $jobDetail->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Unit</span><p>{{ $jobDetail->job_unit }}</p></div>
                    <div><span class="text-gray-500 text-sm">Chassis</span><p class="font-mono">{{ $jobDetail->chassis }}</p></div>
                    <div><span class="text-gray-500 text-sm">Engineer</span><p>{{ $jobDetail->engineer }}</p></div>
                    <div><span class="text-gray-500 text-sm">Police Number</span><p class="font-mono">{{ $jobDetail->police_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Product</span><p>{{ $jobDetail->product }}</p></div>
                    <div><span class="text-gray-500 text-sm">Received By</span><p>{{ $jobDetail->received_by }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $jobDetail->status }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status 2</span><p>{{ $jobDetail->status2 }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Cost Breakdown</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div><span class="text-gray-500 text-sm">Cost 0</span><p class="text-right font-mono">{{ number_format($jobDetail->cost0, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Cost 1</span><p class="text-right font-mono">{{ number_format($jobDetail->cost1, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Cost 2</span><p class="text-right font-mono">{{ number_format($jobDetail->cost2, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Cost 3</span><p class="text-right font-mono">{{ number_format($jobDetail->cost3, 2) }}</p></div>
                    <div class="md:col-span-4 border-t pt-2"><span class="text-gray-700 font-semibold text-sm">Total Cost</span><p class="text-right font-mono font-bold text-lg">{{ number_format($jobDetail->total_cost, 2) }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Dates</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Receive Date</span><p>{{ $jobDetail->receive_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Finish Date</span><p>{{ $jobDetail->finish_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Delivery Date</span><p>{{ $jobDetail->delivery_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">ACC Date</span><p>{{ $jobDetail->acc_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Actual Date</span><p>{{ $jobDetail->actual_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Last Operation Date</span><p>{{ $jobDetail->last_operation_date?->format('d/m/Y') }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Operation</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Finish Code</span><p>{{ $jobDetail->finish_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Delivery Code</span><p>{{ $jobDetail->delivery_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Last Operation Time</span><p>{{ $jobDetail->last_operation_time }}</p></div>
                    <div><span class="text-gray-500 text-sm">Operation Code</span><p class="font-mono">{{ $jobDetail->operation_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Operation Description</span><p>{{ $jobDetail->operation_desc }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Notes</h3>
                <p>{{ $jobDetail->notes }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
