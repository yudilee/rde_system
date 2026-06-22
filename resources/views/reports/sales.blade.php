<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sales Report - {{ $year }}</h2>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-2 mb-4">
                    <select name="year" class="rounded border-gray-300 shadow-sm">
                        @for($y = now()->year; $y >= 2016; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">Filter</button>
                </form>
                <div class="flex justify-end mb-4">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="bg-green-50 p-3 rounded text-center">
                        <div class="text-xl font-bold text-green-800">{{ number_format($grandTotal, 2) }}</div>
                        <div class="text-sm text-green-600">Total Sales</div>
                    </div>
                    <div class="bg-blue-50 p-3 rounded text-center">
                        <div class="text-xl font-bold text-blue-800">{{ number_format($grandFifoProfit, 2) }}</div>
                        <div class="text-sm text-blue-600">Gross Profit (FIFO)</div>
                    </div>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Month</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Transactions</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Sales Value</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">FIFO Cost</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Profit</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($sales as $s)
                        @php $profit = $s->total_amount - $s->total_fifo_cost; $margin = $s->total_amount > 0 ? round(($profit/$s->total_amount)*100, 1) : 0; @endphp
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3">{{ Carbon\Carbon::createFromFormat('m', $s->month)->format('F') }}</td>
                            <td class="px-4 py-3 text-right">{{ $s->trans_count }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($s->total_qty, 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold">{{ number_format($s->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($s->total_fifo_cost, 2) }}</td>
                            <td class="px-4 py-3 text-right {{ $profit >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($profit, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ $margin }}%</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-6 text-gray-500">No sales data for {{ $year }}.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-100 font-semibold">
                        <tr>
                            <td class="px-4 py-3">Total</td>
                            <td class="px-4 py-3 text-right">{{ $sales->sum('trans_count') }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($sales->sum('total_qty'), 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($grandTotal, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($sales->sum('total_fifo_cost'), 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($grandFifoProfit, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ $grandTotal > 0 ? round(($grandFifoProfit/$grandTotal)*100, 1) : 0 }}%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
