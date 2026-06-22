<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Schedule Template: {{ $scheduleTemplate->job_number ?? $scheduleTemplate->id }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="{{ route('schedule-templates.update', $scheduleTemplate) }}">
                    @csrf
                    @method('PUT')
                    @include('schedule-templates.form')
                    <div class="mt-6 flex justify-end gap-2">
                        <a href="{{ route('schedule-templates.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Cancel</a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
