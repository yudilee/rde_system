<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Schedule Template: {{ $scheduleTemplate->job_number ?? $scheduleTemplate->id }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('schedule-templates.edit', $scheduleTemplate) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('schedule-templates.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Schedule Template Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Sequence Code</span><p>{{ $scheduleTemplate->sequence_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sequence Number</span><p>{{ $scheduleTemplate->sequence_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Number</span><p class="font-mono">{{ $scheduleTemplate->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $scheduleTemplate->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Unit</span><p>{{ $scheduleTemplate->job_unit }}</p></div>
                    <div><span class="text-gray-500 text-sm">Operation Code</span><p>{{ $scheduleTemplate->operation_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Work Date</span><p>{{ $scheduleTemplate->work_date ? \Carbon\Carbon::parse($scheduleTemplate->work_date)->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Work Hours</span><p>{{ $scheduleTemplate->work_hours }}</p></div>
                    <div><span class="text-gray-500 text-sm">Start Time</span><p>{{ $scheduleTemplate->start_time }}</p></div>
                    <div><span class="text-gray-500 text-sm">Stop Time</span><p>{{ $scheduleTemplate->stop_time }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $scheduleTemplate->status }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
