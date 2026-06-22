<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                <a href="{{ route('parts.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-blue-50 transition block">
                    <div class="text-3xl font-bold text-blue-600">{{ number_format($totalParts) }}</div>
                    <div class="text-gray-500 text-sm mt-1">Total Parts</div>
                </a>
                <a href="{{ route('customers.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-green-50 transition block">
                    <div class="text-3xl font-bold text-green-600">{{ number_format($totalCustomers) }}</div>
                    <div class="text-gray-500 text-sm mt-1">Total Customers</div>
                </a>
                <a href="{{ route('vendors.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-purple-50 transition block">
                    <div class="text-3xl font-bold text-purple-600">{{ number_format($totalVendors) }}</div>
                    <div class="text-gray-500 text-sm mt-1">Total Vendors</div>
                </a>
                <a href="{{ route('job-orders.index', ['status' => 'in_production']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-orange-50 transition block">
                    <div class="text-3xl font-bold text-orange-600">{{ number_format($totalJobs) }}</div>
                    <div class="text-gray-500 text-sm mt-1">Active Jobs</div>
                </a>
                <a href="{{ route('parts.index', ['filter' => 'low_stock']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-red-50 transition block">
                    <div class="text-3xl font-bold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-gray-600' }}">{{ number_format($lowStockCount) }}</div>
                    <div class="text-gray-500 text-sm mt-1">Low Stock Items</div>
                </a>
                <a href="{{ route('reports.balance-sheet') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-indigo-50 transition block">
                    <div class="text-lg font-bold text-indigo-600">Rp {{ number_format($inventoryValue, 0, ',', '.') }}</div>
                    <div class="text-gray-500 text-sm mt-1">Inventory Value</div>
                </a>
                <a href="{{ route('purchase-orders.index', ['status' => 'O']) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-cyan-50 transition block">
                    <div class="text-3xl font-bold text-cyan-600">{{ number_format($openPoCount) }}</div>
                    <div class="text-gray-500 text-sm mt-1">Open POs</div>
                </a>
                <a href="{{ route('reports.ar-aging') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-emerald-50 transition block">
                    <div class="text-lg font-bold text-emerald-600">Rp {{ number_format($totalArBalance, 0, ',', '.') }}</div>
                    <div class="text-gray-500 text-sm mt-1">AR Balance (Outstanding)</div>
                </a>
                <a href="{{ route('reports.ap-aging') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md hover:bg-rose-50 transition block">
                    <div class="text-lg font-bold text-rose-600">Rp {{ number_format($totalApBalance, 0, ',', '.') }}</div>
                    <div class="text-gray-500 text-sm mt-1">AP Balance (Outstanding)</div>
                </a>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-lg font-bold text-amber-600">Rp {{ number_format($monthPurchases, 0, ',', '.') }}</div>
                    <div class="text-gray-500 text-sm mt-1">MTD Purchases</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-lg font-bold text-sky-600">Rp {{ number_format($monthSales->total, 0, ',', '.') }}</div>
                    <div class="text-gray-500 text-sm mt-1">MTD Sales</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-lg font-bold text-teal-600">Rp {{ number_format($monthSales->cost, 0, ',', '.') }}</div>
                    <div class="text-gray-500 text-sm mt-1">MTD COGS</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-lg font-bold text-green-600">Rp {{ number_format($grossProfit, 0, ',', '.') }}</div>
                    <div class="text-gray-500 text-sm mt-1">Gross Profit</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-3xl font-bold text-blue-600">{{ $profitMargin }}%</div>
                    <div class="text-gray-500 text-sm mt-1">Profit Margin</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="font-semibold text-gray-800">Top Selling Parts (MTD)</h3>
                    </div>
                    <div class="p-6">
                        @if($topParts->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead><tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Part#</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Qty Sold</th>
                                </tr></thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($topParts as $p)
                                    <tr class="even:bg-gray-50">
                                        <td class="px-3 py-2 text-sm font-mono">{{ $p->part_number }}</td>
                                        <td class="px-3 py-2 text-sm text-right font-semibold">{{ number_format($p->total_qty, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-gray-500 text-sm">No sales this month.</p>
                        @endif
                    </div>
                </div>
                <div></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Monthly Trend ({{ now()->year }})</h3>
                    <canvas id="chartTrend" height="200"></canvas>
                </div>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="font-semibold text-gray-800">Low Stock Items</h3>
                    </div>
                    <div class="p-6">
                        @if($lowStockItems->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead><tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Part#</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Stock</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Min</th>
                                </tr></thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($lowStockItems as $p)
                                    <tr class="even:bg-gray-50">
                                        <td class="px-3 py-2 text-sm font-mono">{{ $p->part_number }}</td>
                                        <td class="px-3 py-2 text-sm text-right text-red-600 font-semibold">{{ number_format($p->stock_qty, 2) }}</td>
                                        <td class="px-3 py-2 text-sm text-right">{{ number_format($p->min_stock, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-gray-500 text-sm">All items above minimum stock.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-800">Recent Transactions</h3>
                </div>
                <div class="p-6">
                    @if($recentTransactions->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Voucher</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Part</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($recentTransactions as $t)
                                <tr class="even:bg-gray-50">
                                    <td class="px-4 py-2 text-sm">{{ $t->voucher_date ? \Carbon\Carbon::parse($t->voucher_date)->format('d/m/Y') : '' }}</td>
                                    <td class="px-4 py-2 text-sm font-mono">{{ $t->voucher_number }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $t->part_number }}</td>
                                    <td class="px-4 py-2 text-sm text-right">{{ number_format($t->quantity, 2) }}</td>
                                    <td class="px-4 py-2 text-sm text-right">{{ number_format($t->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500 text-sm">No recent transactions.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
    new Chart(document.getElementById('chartTrend'), {
        type: 'line',
        data: {
            labels: @json($chartMonths),
            datasets: [
                { label: 'Sales', data: @json($chartSales), borderColor: '#059669', tension: 0.3, fill: false },
                { label: 'Purchases', data: @json($chartPurchases), borderColor: '#d97706', tension: 0.3, fill: false },
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v/1e6).toFixed(1) + 'M' } } }
        }
    });
    </script>
</x-app-layout>
