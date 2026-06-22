<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Profile: {{ $jobProfile->profile_code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('job-profiles.edit', $jobProfile) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('job-profiles.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Basic Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Profile Code</span><p class="font-mono font-semibold">{{ $jobProfile->profile_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Description Code</span><p>{{ $jobProfile->job_description_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Number</span><p>{{ $jobProfile->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $jobProfile->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $jobProfile->status }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Cost Breakdown</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Unit Price</span><p class="text-lg font-semibold">{{ number_format($jobProfile->unit_price, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Units</span><p class="text-lg font-semibold">{{ number_format($jobProfile->units, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sparepart Cost</span><p>{{ number_format($jobProfile->sparepart_cost, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Labor Cost</span><p>{{ number_format($jobProfile->labor_cost, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Overhead Cost</span><p>{{ number_format($jobProfile->overhead_cost, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Profit</span><p>{{ number_format($jobProfile->profit, 2) }}</p></div>
                    <div class="md:col-span-3"><span class="text-gray-500 text-sm">Total Cost</span><p class="text-xl font-bold text-blue-600">{{ number_format($jobProfile->total_cost, 2) }}</p></div>
                </div>
            </div>

            @if($jobProfile->description)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Description</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $jobProfile->description }}</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
