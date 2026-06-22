<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transaction Register</h2>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-2 mb-4 flex-wrap">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded border-gray-300 shadow-sm">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded border-gray-300 shadow-sm">
                    <select name="type" class="rounded border-gray-300 shadow-sm">
                        <option value="">All Types</option>
                        <option value="00" {{ $type == '00' ? 'selected' : '' }}>Receipt</option>
                        <option value="10" {{ $type == '10' ? 'selected' : '' }}>Transfer</option>
                        <option value="11" {{ $type == '11' ? 'selected' : '' }}>Sales</option>
                        <option value="20" {{ $type == '20' ? 'selected' : '' }}>Adj+</option>
                        <option value="21" {{ $type == '21' ? 'selected' : '' }}>Adj-</option>
                    </select>
                    <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">Generate</button>
                </form>

                <div class="flex justify-end mb-4">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                </div>

                <h3 class="font-bold text-lg mb-2">Summary by Type</h3>
                <table class="min-w-full divide-y divide-gray-200 mb-6">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium uppercase">Type</th>
                            <th class="px-4 py-2 text-right text-xs font-medium uppercase">Count</th>
                            <th class="px-4 py-2 text-right text-xs font-medium uppercase">Total Qty</th>
                            <th class="px-4 py-2 text-right text-xs font-medium uppercase">Total Amount</th>
                            <th class="px-4 py-2 text-right text-xs font-medium uppercase">Total Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($summary as $s)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-2">{{ $s->transaction_type2 }}</td>
                            <td class="px-4 py-2 text-right">{{ $s->count }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format($s->total_qty, 2) }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format($s->total_amount, 2) }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format($s->total_fifo, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <h3 class="font-bold text-lg mb-2">Detail</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Voucher#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Part#</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Amount</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">FIFO Cost</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $t)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $t->voucher_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $t->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $t->transaction_type2 }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $t->part_number }}</td>
                            <td class="px-4 py-3 text-sm text-right {{ $t->transaction_type1 == 'I' ? 'text-green-600' : 'text-red-600' }}">{{ number_format($t->quantity, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($t->amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($t->fifo_cost, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-6 text-gray-500">No transactions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $transactions->appends(['date_from' => $dateFrom, 'date_to' => $dateTo, 'type' => $type])->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
