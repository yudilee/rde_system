<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Group: {{ $group->group_name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('groups.edit', $group) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('groups.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Part Number</span><p class="font-mono font-semibold">{{ $group->part_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Group Name</span><p>{{ $group->group_name }}</p></div>
                    <div class="md:col-span-2"><span class="text-gray-500 text-sm">Notes</span><p>{{ $group->notes }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
