<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">AR Aging</h2>
            <div class="flex gap-2 items-center">
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
            </div>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="bg-green-50 p-4 rounded mb-4 text-center">
                    <div class="text-2xl font-bold text-green-800">{{ number_format($grandTotal, 2) }}</div>
                    <div class="text-sm text-green-600">Total Outstanding Receivables</div>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Customer Code</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Name</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Invoices</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Total Due</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($customers as $c)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 font-mono">{{ $c['customer_code'] }}</td>
                            <td class="px-4 py-3">{{ $c['name'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $c['invoice_count'] }}</td>
                            <td class="px-4 py-3 text-right font-semibold">{{ number_format($c['total_due'], 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-6 text-gray-500">No outstanding receivables.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-100 font-semibold">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right">Grand Total</td>
                            <td class="px-4 py-3 text-right">{{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
