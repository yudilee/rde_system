<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Description Code: {{ $jobDescriptionCode->code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('job-description-codes.edit', $jobDescriptionCode) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('job-description-codes.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Job Description Code Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Position</span><p>{{ $jobDescriptionCode->position }}</p></div>
                    <div><span class="text-gray-500 text-sm">Length</span><p>{{ $jobDescriptionCode->length }}</p></div>
                    <div><span class="text-gray-500 text-sm">Code</span><p class="font-mono font-semibold">{{ $jobDescriptionCode->code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description</span><p>{{ $jobDescriptionCode->description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Long Description</span><p>{{ $jobDescriptionCode->long_description }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
