<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Operation: {{ $jobOperation->operation_code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('job-operations.edit', $jobOperation) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('job-operations.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Job Operation Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Job Description Code</span><p class="font-mono font-semibold">{{ $jobOperation->job_description_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sequence Number</span><p>{{ $jobOperation->sequence_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Operation Code</span><p class="font-mono">{{ $jobOperation->operation_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Work Hours</span><p>{{ number_format($jobOperation->work_hours, 1) }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
