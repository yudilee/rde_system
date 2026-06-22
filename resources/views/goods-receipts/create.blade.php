<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Goods Receipt') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(!$po)
                    <!-- Step 1: Select Purchase Order -->
                    <div class="max-w-xl mx-auto py-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Select Purchase Order to Receive</h3>
                        <form method="GET" action="{{ route('goods-receipts.create') }}" class="space-y-4">
                            <div>
                                <label for="po" class="block text-sm font-medium text-gray-700">Open Purchase Order</label>
                                <select name="po" id="po" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    <option value="">-- Choose PO --</option>
                                    @foreach($purchaseOrders as $order)
                                        <option value="{{ $order->voucher_number }}" {{ request('po') == $order->voucher_number ? 'selected' : '' }}>
                                            {{ $order->voucher_number }} ({{ $order->vendor_code }} - {{ $order->vendor_name }}, {{ $order->voucher_date->format('d/m/Y') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm shadow-sm transition duration-150">
                                    Load PO Details
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <!-- Step 2: Create Goods Receipt -->
                    <div class="mb-6 flex justify-between items-center border-b border-gray-100 pb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Goods Receipt for Purchase Order: <span class="font-mono text-blue-600">{{ $po->voucher_number }}</span></h3>
                            <p class="text-sm text-gray-500">Vendor: {{ $po->vendor_code }} - {{ $po->vendor_name }}</p>
                        </div>
                        <a href="{{ route('goods-receipts.create') }}" class="text-sm text-blue-600 hover:underline">Change PO</a>
                    </div>

                    <form method="POST" action="{{ route('goods-receipts.store') }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="po_number" value="{{ $po->voucher_number }}">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="gr_date" class="block text-sm font-medium text-gray-700">Receipt Date</label>
                                <input type="date" name="gr_date" id="gr_date" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700">Notes / Remarks</label>
                                <textarea name="notes" id="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="Optional comments..."></textarea>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="text-md font-semibold text-gray-900 mb-4">Line Items</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 border border-gray-100 rounded-md">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Part Number</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ordered Qty</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Prev Received</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Cost</th>
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Receiving Qty</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        @foreach($lines as $index => $line)
                                            @php
                                                $remaining = $line->quantity - $line->quantity_received;
                                                if($remaining < 0) $remaining = 0;
                                            @endphp
                                            <tr>
                                                <td class="px-4 py-3 text-sm font-mono font-bold text-gray-800">
                                                    {{ $line->part_number }}
                                                    <input type="hidden" name="items[{{ $index }}][part_number]" value="{{ $line->part_number }}">
                                                    <input type="hidden" name="items[{{ $index }}][uom]" value="{{ $line->uom }}">
                                                    <input type="hidden" name="items[{{ $index }}][conversion_factor]" value="{{ $line->conversion_factor }}">
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-600">
                                                    {{ $line->description }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-right text-gray-900 font-medium">
                                                    {{ number_format($line->quantity, 2) }} {{ $line->uom }}
                                                    <input type="hidden" name="items[{{ $index }}][quantity_ordered]" value="{{ $line->quantity }}">
                                                </td>
                                                <td class="px-4 py-3 text-sm text-right text-gray-500">
                                                    {{ number_format($line->quantity_received, 2) }} {{ $line->uom }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-right text-gray-700">
                                                    {{ number_format($line->unit_price, 2) }} / {{ $line->uom }}
                                                    <input type="hidden" name="items[{{ $index }}][unit_cost]" value="{{ $line->unit_price }}">
                                                </td>
                                                <td class="px-4 py-3 text-sm">
                                                    <input type="number" name="items[{{ $index }}][quantity_received]" value="{{ number_format($remaining, 4, '.', '') }}" step="0.0001" min="0" max="{{ $remaining }}" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-right font-semibold text-blue-600 bg-blue-50/20">
                                                    <span class="text-xs text-gray-500 block text-right mt-0.5">in {{ $line->uom }}</span>
                                                </td>
                                                <td class="px-4 py-3 text-sm">
                                                    <input type="text" name="items[{{ $index }}][notes]" placeholder="Optional notes" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-4">
                            <a href="{{ route('goods-receipts.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold py-2 px-4 rounded text-sm transition duration-150">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded text-sm shadow-sm transition duration-150">
                                Save Draft Goods Receipt
                            </button>
                        </div>
                    </form>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
