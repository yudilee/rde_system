<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Income Statement - {{ $year }}</h2>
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

                <div class="grid grid-cols-4 gap-4 mb-6">
                    <div class="bg-green-50 p-3 rounded text-center">
                        <div class="text-xl font-bold text-green-800">{{ number_format($totalRevenue, 2) }}</div>
                        <div class="text-sm text-green-600">Total Revenue</div>
                    </div>
                    <div class="bg-yellow-50 p-3 rounded text-center">
                        <div class="text-xl font-bold text-yellow-800">{{ number_format($totalCogs, 2) }}</div>
                        <div class="text-sm text-yellow-600">Total COGS</div>
                    </div>
                    <div class="bg-blue-50 p-3 rounded text-center">
                        <div class="text-xl font-bold text-blue-800">{{ number_format($grossProfit, 2) }}</div>
                        <div class="text-sm text-blue-600">Gross Profit</div>
                    </div>
                    <div class="bg-purple-50 p-3 rounded text-center">
                        <div class="text-xl font-bold text-purple-800">{{ number_format($netIncome, 2) }}</div>
                        <div class="text-sm text-purple-600">Net Income</div>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Month</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Revenue</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">COGS</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Gross Profit</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Expenses</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Net Income</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($months as $m)
                        @php $gp = $m->revenue - $m->cogs; $ni = $gp - $m->expenses; @endphp
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3">{{ Carbon\Carbon::createFromFormat('m', $m->month)->format('F') }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($m->revenue, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($m->cogs, 2) }}</td>
                            <td class="px-4 py-3 text-right {{ $gp >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($gp, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($m->expenses, 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $ni >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($ni, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-6 text-gray-500">No data for {{ $year }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
