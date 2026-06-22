<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('reports.stock-valuation') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Stock Valuation</h3>
                    <p class="text-gray-600 text-sm">Inventory value by account code, low stock warnings</p>
                </a>
                <a href="{{ route('reports.purchasing') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Purchasing</h3>
                    <p class="text-gray-600 text-sm">Purchase orders within date range</p>
                </a>
                <a href="{{ route('reports.sales') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Sales</h3>
                    <p class="text-gray-600 text-sm">Monthly sales summary with cost/profit analysis</p>
                </a>
                <a href="{{ route('reports.job-costing') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Job Costing</h3>
                    <p class="text-gray-600 text-sm">Cost breakdown per job order</p>
                </a>
                <a href="{{ route('reports.transaction-register') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Transaction Register</h3>
                    <p class="text-gray-600 text-sm">Detailed transaction log with summary by type</p>
                </a>
                <a href="{{ route('reports.ap-aging') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">AP Aging</h3>
                    <p class="text-gray-600 text-sm">Outstanding payables by vendor</p>
                </a>
                <a href="{{ route('reports.ar-aging') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">AR Aging</h3>
                    <p class="text-gray-600 text-sm">Outstanding receivables by customer</p>
                </a>
                <a href="{{ route('reports.inventory-movement') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Inventory Movement</h3>
                    <p class="text-gray-600 text-sm">Part movement summary (in/out) by period</p>
                </a>
                <a href="{{ route('reports.general-ledger') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">General Ledger</h3>
                    <p class="text-gray-600 text-sm">Ledger entries grouped by account with balance</p>
                </a>
                <a href="{{ route('reports.trial-balance') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Trial Balance</h3>
                    <p class="text-gray-600 text-sm">Account debit/credit totals and running balance</p>
                </a>
                <a href="{{ route('reports.income-statement') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Income Statement</h3>
                    <p class="text-gray-600 text-sm">Revenue vs expenses P&amp;L summary</p>
                </a>
                <a href="{{ route('reports.balance-sheet') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Balance Sheet</h3>
                    <p class="text-gray-600 text-sm">Assets, liabilities, and equity calculation</p>
                </a>
                <a href="{{ route('reports.cash-flow') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg">Cash Flow</h3>
                    <p class="text-gray-600 text-sm">Cash inflows and outflows by period</p>
                </a>
                <a href="{{ route('reports.bom-cost-analysis') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg text-indigo-700">BOM Cost Analysis</h3>
                    <p class="text-gray-600 text-sm">BOM standard vs actual material & labor variance</p>
                </a>
                <a href="{{ route('reports.vendor-performance') }}" class="bg-white p-6 rounded shadow hover:shadow-lg transition">
                    <h3 class="font-bold text-lg text-green-700">Vendor Performance</h3>
                    <p class="text-gray-600 text-sm">Lead times, delivery accuracy, and price variance</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
