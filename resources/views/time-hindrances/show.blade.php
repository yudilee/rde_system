<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Time Hindrance: {{ $timeHindrance->hindrance_code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('time-hindrances.edit', $timeHindrance) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('time-hindrances.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Time Hindrance Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Job Number</span><p class="font-mono">{{ $timeHindrance->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $timeHindrance->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Unit</span><p>{{ $timeHindrance->job_unit }}</p></div>
                    <div><span class="text-gray-500 text-sm">Hindrance Code</span><p class="font-mono">{{ $timeHindrance->hindrance_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Hindrance Description</span><p>{{ $timeHindrance->hindrance_description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Work Date</span><p>{{ $timeHindrance->work_date ? \Carbon\Carbon::parse($timeHindrance->work_date)->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Start Time</span><p>{{ $timeHindrance->start_time }}</p></div>
                    <div><span class="text-gray-500 text-sm">Stop Time</span><p>{{ $timeHindrance->stop_time }}</p></div>
                    <div><span class="text-gray-500 text-sm">Work Hours</span><p>{{ $timeHindrance->work_hours }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
