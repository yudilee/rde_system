<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Order: {{ $jobOrder->job_number }}-{{ $jobOrder->job_type }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('job-orders.edit', $jobOrder) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('job-orders.print-spk', $jobOrder) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Print SPK</a>
                <a href="{{ route('job-orders.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <x-workflow-panel :document="$jobOrder" />
            <x-document-links :document="$jobOrder" />

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Job Order Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Job Number</span><p class="font-mono font-semibold">{{ $jobOrder->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $jobOrder->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Date</span><p>{{ $jobOrder->job_date ? \Carbon\Carbon::parse($jobOrder->job_date)->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Contract</span><p>{{ $jobOrder->contract_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description Code</span><p>{{ $jobOrder->job_description_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Units</span><p>{{ $jobOrder->units }}</p></div>
                    <div><span class="text-gray-500 text-sm">Chassis</span><p class="font-mono">{{ $jobOrder->chassis }}</p></div>
                    <div><span class="text-gray-500 text-sm">Police Number</span><p>{{ $jobOrder->police_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $jobOrder->status }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Customer Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Code</span><p>{{ $jobOrder->customer_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Name</span><p>{{ $jobOrder->customer_name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Address</span><p>{{ $jobOrder->customer_address }}</p></div>
                    <div><span class="text-gray-500 text-sm">City</span><p>{{ $jobOrder->customer_city }}</p></div>
                </div>
            </div>

            @if($jobOrder->notes)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Notes</h3>
                <p class="text-sm">{{ $jobOrder->notes }}</p>
            </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Job Details</h3>
                @if($jobDetails->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Unit</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Cost 0</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Cost 1</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Cost 2</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Cost 3</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Total Cost</th><th class="text-center text-xs font-medium text-gray-500 uppercase py-2">Status</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($jobDetails as $jd)
                        <tr class="even:bg-gray-50">
                            <td class="py-2 text-sm">{{ $jd->job_unit }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($jd->cost0, 2) }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($jd->cost1, 2) }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($jd->cost2, 2) }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($jd->cost3, 2) }}</td>
                            <td class="py-2 text-sm text-right font-semibold">{{ number_format($jd->total_cost, 2) }}</td>
                            <td class="py-2 text-sm text-center">{{ $jd->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500 text-sm">No job details.</p>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Job Units</h3>
                @if($units->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Unit#</th><th class="text-center text-xs font-medium text-gray-500 uppercase py-2">Status</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Operation</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Last Op Date</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Finish Date</th><th class="text-center text-xs font-medium text-gray-500 uppercase py-2">Actions</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($units as $unit)
                        <tr class="even:bg-gray-50">
                            <td class="py-2 text-sm font-mono">{{ $unit->unit_number }}</td>
                            <td class="py-2 text-sm text-center">
                                @if($unit->status === 'W')<span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-0.5 rounded">Waiting</span>
                                @elseif($unit->status === 'P')<span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded">Progress</span>
                                @elseif($unit->status === 'F')<span class="bg-green-100 text-green-800 text-xs px-2 py-0.5 rounded">Finished</span>
                                @else{{ $unit->status }}@endif
                            </td>
                            <td class="py-2 text-sm">{{ $unit->operation_code }}</td>
                            <td class="py-2 text-sm">{{ $unit->last_operation_date ? \Carbon\Carbon::parse($unit->last_operation_date)->format('d/m/Y') : '' }}</td>
                            <td class="py-2 text-sm">{{ $unit->finish_date ? \Carbon\Carbon::parse($unit->finish_date)->format('d/m/Y') : '' }}</td>
                            <td class="py-2 text-sm text-center">
                                <a href="{{ route('job-units.show', $unit) }}" class="text-blue-600 hover:underline text-xs">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500 text-sm">No units created yet. <a href="{{ route('job-units.create', ['job_number' => $jobOrder->job_number]) }}" class="text-blue-600 hover:underline">Create units</a></p>
                @endif
            </div>

            <div class="max-w-2xl">
                <x-timeline :timelineable="$jobOrder" :entries="$entries" />
            </div>
        </div>
    </div>
</x-app-layout>
