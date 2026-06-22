<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">General Ledger</h2>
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
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Reference</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Description</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Debit</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Credit</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @php $balance = 0; @endphp
                        @forelse($entries as $e)
                        @php
                            $debit = $e->amount > 0 ? $e->amount : 0;
                            $credit = $e->amount < 0 ? abs($e->amount) : 0;
                            $balance += $e->amount;
                        @endphp
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $e->reference_date }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $e->reference }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $e->description }} <span class="text-xs text-gray-400">({{ $e->account_code }})</span></td>
                            <td class="px-4 py-3 text-sm text-right">{{ $debit > 0 ? number_format($debit, 2) : '' }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ $credit > 0 ? number_format($credit, 2) : '' }}</td>
                            <td class="px-4 py-3 text-sm text-right font-semibold">{{ number_format($balance, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-6 text-gray-500">No ledger entries found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $entries->appends(['date_from' => $dateFrom, 'date_to' => $dateTo])->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
