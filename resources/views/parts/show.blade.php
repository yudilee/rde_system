<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Part: {{ $part->part_number }} - {{ $part->description }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('parts.edit', $part) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('parts.stock-history', $part) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">Stock History</a>
                <a href="{{ route('parts.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Basic Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Part Number</span><p class="font-mono font-semibold">{{ $part->part_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description</span><p>{{ $part->description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Unit</span><p>{{ $part->unit }}</p></div>
                    <div><span class="text-gray-500 text-sm">Location</span><p>{{ $part->location }}</p></div>
                    <div><span class="text-gray-500 text-sm">Account Code</span><p class="font-mono">{{ $part->account_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status Flags</span><p>{{ $part->status_flags }}</p></div>
                </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">UOM Conversions</h3>
                @if($part->uomConversions->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Alternate UOM</th>
                            <th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Conversion Factor</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase py-2 pl-4">Formula</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($part->uomConversions as $uc)
                        <tr class="even:bg-gray-50">
                            <td class="py-2 text-sm font-semibold">{{ $uc->uom }}</td>
                            <td class="py-2 text-sm text-right font-mono">{{ number_format($uc->conversion_factor, 4) }}</td>
                            <td class="py-2 text-sm text-gray-600 pl-4">1 {{ $uc->uom }} = {{ number_format($uc->conversion_factor, 4) }} {{ $part->unit }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500 text-sm">No UOM conversions defined for this part. Base UOM: <span class="font-semibold">{{ $part->unit }}</span>.</p>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Stock & Pricing</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <span class="text-gray-500 text-sm">Stock Qty</span>
                        <p class="text-xl font-bold {{ $part->stock_qty <= $part->min_stock && $part->min_stock > 0 ? 'text-red-600' : '' }}">{{ number_format($part->stock_qty, 2) }}</p>
                    </div>
                    <div><span class="text-gray-500 text-sm">Min Stock</span><p>{{ number_format($part->min_stock, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Max Stock</span><p>{{ number_format($part->max_stock, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Avg Cost</span><p>{{ number_format($part->avg_cost, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Last Cost</span><p>{{ number_format($part->last_cost, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sales Price</span><p>{{ number_format($part->sales_price, 0) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Profit %</span><p>{{ number_format($part->profit_percent, 2) }}%</p></div>
                </div>
                @if($part->vendor1_code)
                <div class="mt-4 border-t pt-4">
                    <h4 class="font-medium mb-2">Vendor Prices</h4>
                    <table class="min-w-full text-sm">
                        <thead><tr class="border-b"><th class="text-left py-1">Vendor</th><th class="text-right py-1">Price</th><th class="text-right py-1">Date</th></tr></thead>
                        <tbody>
                            @if($part->vendor1_code)<tr><td class="py-1">{{ $part->vendor1_code }}</td><td class="text-right">{{ number_format($part->price1, 2) }}</td><td class="text-right">{{ $part->price1_date ? $part->price1_date->format('d/m/Y') : '' }}</td></tr>@endif
                            @if($part->vendor2_code)<tr><td class="py-1">{{ $part->vendor2_code }}</td><td class="text-right">{{ number_format($part->price2, 2) }}</td><td class="text-right">{{ $part->price2_date ? $part->price2_date->format('d/m/Y') : '' }}</td></tr>@endif
                            @if($part->vendor3_code)<tr><td class="py-1">{{ $part->vendor3_code }}</td><td class="text-right">{{ number_format($part->price3, 2) }}</td><td class="text-right">{{ $part->price3_date ? $part->price3_date->format('d/m/Y') : '' }}</td></tr>@endif
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">FIFO Layers</h3>
                @if($fifoLayers->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Qty</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Unit Cost</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Total Cost</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($fifoLayers as $fl)
                        <tr class="even:bg-gray-50"><td class="py-2 text-sm">{{ number_format($fl->quantity, 2) }}</td><td class="py-2 text-sm text-right">{{ number_format($fl->unit_cost, 2) }}</td><td class="py-2 text-sm text-right">{{ number_format($fl->total_cost, 2) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500 text-sm">No FIFO layers.</p>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Average Cost</h3>
                @if($avgCost)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Quantity</span><p>{{ number_format($avgCost->quantity, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Unit Cost</span><p>{{ number_format($avgCost->unit_cost, 2) }}</p></div>
                </div>
                @else
                <p class="text-gray-500 text-sm">No average cost data.</p>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Recent Transactions (Last 20)</h3>
                @if($recentTransactions->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Date</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Voucher</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Qty</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Price</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Amount</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($recentTransactions as $t)
                        <tr class="even:bg-gray-50">
                            <td class="py-2 text-sm">{{ $t->voucher_date ? \Carbon\Carbon::parse($t->voucher_date)->format('d/m/Y') : '' }}</td>
                            <td class="py-2 text-sm font-mono">{{ $t->voucher_number }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($t->quantity, 2) }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($t->unit_price, 2) }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($t->amount, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500 text-sm">No transactions.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
