<x-portal-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Invoices & Payments</h1>
        <p class="text-sm text-gray-600">View your invoices, payments applied, and current outstanding balances.</p>
    </div>

    <!-- Outstanding Balance Card -->
    @php
        $unpaidInvoices = $invoices->filter(fn($i) => (float)$i->paid_amount < (float)$i->total_amount);
        $totalOutstanding = $unpaidInvoices->sum(fn($i) => (float)$i->total_amount - (float)$i->paid_amount);
    @endphp
    <div class="bg-indigo-900 text-white rounded-lg shadow-sm p-6 mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h3 class="text-indigo-200 text-xs font-semibold uppercase tracking-wider mb-1">Total Outstanding Balance</h3>
            <p class="text-3xl font-extrabold">{{ number_format($totalOutstanding, 2) }}</p>
        </div>
        <div class="text-sm text-indigo-200 md:text-right">
            <p>Showing {{ $unpaidInvoices->count() }} outstanding invoice(s).</p>
            <p class="mt-1 text-xs text-indigo-300">Please settle payments to our standard bank accounts.</p>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Invoice #</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Voucher Date</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Invoice Amount</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Paid Amount</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Remaining Balance</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($invoices as $invoice)
                        @php
                            $balance = (float)$invoice->total_amount - (float)$invoice->paid_amount;
                            $statusLabel = 'Unpaid';
                            $statusColor = 'bg-red-100 text-red-800';
                            if ($invoice->paid_amount >= $invoice->total_amount) {
                                $statusLabel = 'Paid';
                                $statusColor = 'bg-green-100 text-green-800';
                            } elseif ($invoice->paid_amount > 0) {
                                $statusLabel = 'Partially Paid';
                                $statusColor = 'bg-amber-100 text-amber-800';
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-indigo-600 font-mono">
                                {{ $invoice->voucher_number }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $invoice->voucher_date ? $invoice->voucher_date->format('M d, Y') : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-mono font-medium">
                                {{ number_format($invoice->total_amount, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-mono">
                                {{ number_format($invoice->paid_amount, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right font-mono font-semibold">
                                {{ number_format(max(0, $balance), 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                No invoices found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $invoices->links() }}
    </div>
</x-portal-layout>
