<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Goods Receipt') }}: {{ $gr->gr_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-document-links :document="$gr" />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Status Banner -->
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $gr->gr_number }}</h3>
                        <p class="text-sm text-gray-500">Date: {{ $gr->gr_date ? $gr->gr_date->format('d/m/Y') : '' }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($gr->status === 'draft')
                            <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                Draft
                            </span>
                            <form action="{{ route('goods-receipts.post', $gr) }}" method="POST" class="inline" onsubmit="return confirm('Post this Goods Receipt? This will update stock levels and create inventory transactions.')">
                                @csrf
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-1.5 px-4 rounded text-sm shadow-sm transition duration-150">
                                    Post Goods Receipt
                                </button>
                            </form>
                        @else
                            <span class="px-3 py-1.5 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                <svg class="w-4 h-4 mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Posted
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 bg-gray-50 p-4 rounded-lg">
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase">Purchase Order</span>
                        <a href="{{ route('purchase-orders.index', ['search' => $gr->po_number]) }}" class="text-sm font-mono font-bold text-blue-600 hover:underline">
                            {{ $gr->po_number }}
                        </a>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase">Vendor</span>
                        <span class="text-sm text-gray-900 font-medium">
                            {{ $gr->vendor_code }} - {{ $gr->vendor->name1 ?? 'Vendor' }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase">Received By</span>
                        <span class="text-sm text-gray-900 font-medium">{{ $gr->receiver->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase">Posted By</span>
                        <span class="text-sm text-gray-900 font-medium">{{ $gr->poster->name ?? '-' }}</span>
                    </div>
                </div>

                @if($gr->notes)
                    <div class="mb-8">
                        <span class="block text-xs font-semibold text-gray-400 uppercase mb-1">Notes</span>
                        <p class="text-sm text-gray-700 bg-gray-50/50 p-3 rounded border border-gray-100">{{ $gr->notes }}</p>
                    </div>
                @endif

                <!-- Items Table -->
                <div class="mt-6">
                    <h4 class="text-md font-semibold text-gray-900 mb-4">Received Items</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border border-gray-100 rounded-md">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Part Number</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ordered Qty</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Received Qty</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Factor</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stock Qty Recv</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Cost</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Cost</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach($gr->lines as $line)
                                    <tr class="hover:bg-gray-50/50">
                                        <td class="px-4 py-3 text-sm font-mono font-bold text-gray-800">
                                            {{ $line->part_number }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ $line->part ? $line->part->description : 'Spareparts' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-500">
                                            {{ number_format($line->quantity_ordered, 2) }} {{ $line->uom }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right font-semibold text-gray-900">
                                            {{ number_format($line->quantity_received, 2) }} {{ $line->uom }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-500">
                                            {{ number_format($line->conversion_factor, 4) }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right font-semibold text-blue-600">
                                            {{ number_format($line->stock_qty_received, 2) }} {{ $line->part ? $line->part->unit : '' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-700">
                                            {{ number_format($line->unit_cost, 2) }} / {{ $line->uom }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right font-medium text-gray-900">
                                            {{ number_format($line->quantity_received * $line->unit_cost, 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500">
                                            {{ $line->notes ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6 flex gap-2 border-t border-gray-100 pt-4">
                    <a href="{{ route('goods-receipts.index') }}" class="text-blue-600 hover:underline flex items-center gap-1">
                        &larr; Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
