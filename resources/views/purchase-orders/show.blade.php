<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Purchase Order: ' . $header->voucher_number }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-workflow-panel :document="$header" />
            <x-document-links :document="$header" />
            @include('partials.approval-action-panel', ['document' => $header])

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div><span class="font-semibold">Voucher Number:</span> {{ $header->voucher_number }}</div>
                    <div><span class="font-semibold">Date:</span> {{ $header->voucher_date ? \Carbon\Carbon::parse($header->voucher_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">Vendor:</span> {{ $header->vendor_code }} - {{ $header->vendor_name }}</div>
                    <div><span class="font-semibold">Total Amount:</span> {{ number_format($header->total_amount, 2) }}</div>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Part Number</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">UOM</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Factor</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Discount</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Net Price</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($details as $d)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono">{{ $d->part_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $d->description }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($d->quantity, 2) }}</td>
                            <td class="px-4 py-3 text-sm">{{ $d->uom }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($d->conversion_factor, 4) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($d->stock_qty, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($d->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($d->discount_percent, 2) }}%</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($d->net_price, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($d->amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="10" class="px-4 py-6 text-center text-gray-500">No line items found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('purchase-orders.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
                    <a href="{{ route('purchase-orders.edit', $header) }}" class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">Edit</a>
                    <a href="{{ route('purchase-orders.print-po', $header) }}" class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">Print PO</a>
                    @if(in_array($header->getWorkflowStatus(), ['confirmed', 'sent', 'partial_received']))
                        <a href="{{ route('goods-receipts.create', ['po' => $header->voucher_number]) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-sm font-semibold">
                            Receive Goods
                        </a>
                    @endif
                    @can('delete-records')
                    <form action="{{ route('purchase-orders.destroy', $header) }}" method="POST" class="inline" onsubmit="return confirm('Delete this PO?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">Delete</button>
                    </form>
                    @endcan
                </div>
            </div>

            <div class="mt-6 max-w-3xl">
                <x-timeline :timelineable="$header" :entries="$entries" />
            </div>
        </div>
    </div>
</x-app-layout>
