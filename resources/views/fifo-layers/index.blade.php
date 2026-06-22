<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'FIFO Layers' }}</h2>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <div class="mb-4">
                    <form method="GET" action="{{ route('fifo-layers.index') }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search part number..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Search</button>
                    </form>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Part Number</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Quantity</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Cost</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Cost</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($layers as $layer)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono">{{ $layer->part_number }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($layer->quantity, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($layer->unit_cost, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($layer->total_cost, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No FIFO layers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $layers->appends(['search' => $search ?? ''])->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
