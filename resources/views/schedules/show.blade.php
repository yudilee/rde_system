<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Schedule: {{ $schedule->job_number ?? $schedule->id }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('schedules.edit', $schedule) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('schedules.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Schedule Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Sequence Code</span><p class="font-mono">{{ $schedule->sequence_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sequence Number</span><p>{{ $schedule->sequence_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Number</span><p class="font-mono font-semibold">{{ $schedule->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $schedule->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Unit</span><p>{{ $schedule->job_unit }}</p></div>
                    <div><span class="text-gray-500 text-sm">Operation Code</span><p class="font-mono">{{ $schedule->operation_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Work Date</span><p>{{ $schedule->work_date ? \Carbon\Carbon::parse($schedule->work_date)->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Work Hours</span><p>{{ number_format($schedule->work_hours, 1) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Start Time</span><p>{{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Stop Time</span><p>{{ $schedule->stop_time ? \Carbon\Carbon::parse($schedule->stop_time)->format('H:i') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $schedule->status }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
