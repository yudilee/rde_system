<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Material Group: {{ $materialGroup->part_number }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('material-groups.edit', $materialGroup) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('material-groups.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Material Group Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Part Number</span><p class="font-mono font-semibold">{{ $materialGroup->part_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Group Name</span><p>{{ $materialGroup->group_name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Notes</span><p>{{ $materialGroup->notes }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
