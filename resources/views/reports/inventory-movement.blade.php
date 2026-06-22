<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventory Movement</h2>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-2 mb-4">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded border-gray-300 shadow-sm">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded border-gray-300 shadow-sm">
                    <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">Filter</button>
                </form>
                <div class="flex justify-end mb-4">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Part#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Direction</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Type</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Total Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Total Amount</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Cost</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($movements as $m)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-sm">{{ $m->part_number }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $m->description }}</td>
                            <td class="px-4 py-3 text-sm">{{ $m->transaction_type1 == 'I' ? 'IN' : 'OUT' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $m->transaction_type2 }}</td>
                            <td class="px-4 py-3 text-sm text-right {{ $m->transaction_type1 == 'I' ? 'text-green-600' : 'text-red-600' }}">{{ number_format($m->total_qty, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($m->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($m->total_fifo_cost, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-6 text-gray-500">No movements found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $movements->appends(['date_from' => $dateFrom, 'date_to' => $dateTo])->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
