<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Cash Flow</h2>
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

                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-green-50 p-4 rounded text-center">
                        <div class="text-2xl font-bold text-green-800">Rp {{ number_format($inflows, 0, ',', '.') }}</div>
                        <div class="text-sm text-green-600">Cash Inflows</div>
                    </div>
                    <div class="bg-red-50 p-4 rounded text-center">
                        <div class="text-2xl font-bold text-red-800">Rp {{ number_format($outflows, 0, ',', '.') }}</div>
                        <div class="text-sm text-red-600">Cash Outflows</div>
                    </div>
                    <div class="bg-blue-50 p-4 rounded text-center">
                        <div class="text-2xl font-bold {{ $netCashFlow >= 0 ? 'text-blue-800' : 'text-red-800' }}">Rp {{ number_format($netCashFlow, 0, ',', '.') }}</div>
                        <div class="text-sm text-blue-600">Net Cash Flow</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-lg text-green-700 mb-2">Cash Inflows (Sales)</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Date</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Voucher</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium uppercase">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($inflowDetails as $i)
                                <tr class="even:bg-gray-50">
                                    <td class="px-4 py-2 text-sm">{{ $i->voucher_date?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 text-sm font-mono">{{ $i->voucher_number }}</td>
                                    <td class="px-4 py-2 text-sm text-right text-green-600 font-semibold">{{ number_format($i->amount, 2) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center py-4 text-gray-500 text-sm">No inflows.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-2">{{ $inflowDetails->appends(['date_from' => $dateFrom, 'date_to' => $dateTo])->links() }}</div>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg text-red-700 mb-2">Cash Outflows (Purchases)</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Date</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium uppercase">Voucher</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium uppercase">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($outflowDetails as $o)
                                <tr class="even:bg-gray-50">
                                    <td class="px-4 py-2 text-sm">{{ $o->voucher_date?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 text-sm font-mono">{{ $o->voucher_number }}</td>
                                    <td class="px-4 py-2 text-sm text-right text-red-600 font-semibold">{{ number_format($o->amount, 2) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center py-4 text-gray-500 text-sm">No outflows.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-2">{{ $outflowDetails->appends(['date_from' => $dateFrom, 'date_to' => $dateTo])->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
