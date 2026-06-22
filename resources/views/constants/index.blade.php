<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'System Constants' }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Character Value</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Numeric Value</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Value</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($constants as $c)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono">{{ $c->type }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $c->code }}</td>
                            <td class="px-4 py-3 text-sm">{{ $c->char_value }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ $c->numeric_value !== null ? number_format($c->numeric_value, 2) : '' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $c->date_value ? \Carbon\Carbon::parse($c->date_value)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $c->description }}</td>
                            <td class="px-4 py-3 text-sm text-center">
                                <a href="{{ route('constants.edit', $c) }}" class="text-green-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No constants found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $constants->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
