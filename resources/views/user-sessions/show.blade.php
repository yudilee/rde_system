<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">User Session: {{ $userSession->username }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('user-sessions.edit', $userSession) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('user-sessions.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Session Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Username</span><p class="font-semibold">{{ $userSession->username }}</p></div>
                    <div><span class="text-gray-500 text-sm">Session ID</span><p class="font-mono">{{ $userSession->session_id }}</p></div>
                    <div><span class="text-gray-500 text-sm">Work Date</span><p>{{ $userSession->work_date ? $userSession->work_date->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Start Time</span><p class="font-mono">{{ $userSession->start_time }}</p></div>
                    <div><span class="text-gray-500 text-sm">Stop Time</span><p class="font-mono">{{ $userSession->stop_time }}</p></div>
                    <div><span class="text-gray-500 text-sm">Code</span><p>{{ $userSession->code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Program</span><p>{{ $userSession->program }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
