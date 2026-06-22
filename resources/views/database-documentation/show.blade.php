<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Database Documentation: {{ $databaseDocumentation->file_name }}.{{ $databaseDocumentation->field_name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('database-documentation.edit', $databaseDocumentation) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('database-documentation.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Field Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">File Name</span><p class="font-mono font-semibold">{{ $databaseDocumentation->file_name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Field Name</span><p class="font-mono">{{ $databaseDocumentation->field_name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sequence</span><p>{{ $databaseDocumentation->sequence }}</p></div>
                    <div><span class="text-gray-500 text-sm">Field Type</span><p>{{ $databaseDocumentation->field_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Field Length</span><p>{{ $databaseDocumentation->field_length }}</p></div>
                    <div><span class="text-gray-500 text-sm">Field Decimals</span><p>{{ $databaseDocumentation->field_decimals }}</p></div>
                    <div><span class="text-gray-500 text-sm">File Name 2</span><p>{{ $databaseDocumentation->file_name2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Field Name 2</span><p>{{ $databaseDocumentation->field_name2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $databaseDocumentation->status }}</p></div>
                </div>
                @if($databaseDocumentation->notes)
                <div class="mt-4 border-t pt-4">
                    <h4 class="font-medium mb-2">Notes</h4>
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $databaseDocumentation->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
