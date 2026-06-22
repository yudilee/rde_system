<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Purchasing Report</h2>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-2 mb-4">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="rounded border-gray-300 shadow-sm">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="rounded border-gray-300 shadow-sm">
                    <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">Filter</button>
                </form>
                <div class="flex justify-end mb-4">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                </div>
                <div class="text-lg font-semibold mb-4">Total Purchases: {{ number_format($totalAmount, 2) }}</div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Voucher#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Vendor</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Sparepart</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Tax</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($orders as $o)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $o->voucher_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $o->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $o->vendor_code }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($o->sparepart_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($o->tax_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right font-semibold">{{ number_format($o->total_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No purchase orders found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $orders->appends(['date_from' => $dateFrom, 'date_to' => $dateTo])->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
