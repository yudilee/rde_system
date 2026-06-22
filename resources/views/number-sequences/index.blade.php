<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Number Sequences' }}</h2>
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
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Key</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Current Value</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Start</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stop</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Date</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Digit Length</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($sequences as $seq)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono">{{ $seq->key }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ $seq->current_value }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ $seq->start_value }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ $seq->stop_value }}</td>
                            <td class="px-4 py-3 text-sm">{{ $seq->last_date ? \Carbon\Carbon::parse($seq->last_date)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ $seq->digit_length }}</td>
                            <td class="px-4 py-3 text-sm text-center">
                                <a href="{{ route('number-sequences.edit', $seq) }}" class="text-green-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No number sequences found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $sequences->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
