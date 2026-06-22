<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Part Replacement: {{ $partReplacement->part_number }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('part-replacements.edit', $partReplacement) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('part-replacements.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Part Number</span><p class="font-mono font-semibold">{{ $partReplacement->part_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description Override</span><p>{{ $partReplacement->description_override }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
