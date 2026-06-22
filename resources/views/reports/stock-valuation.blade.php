<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Stock Valuation</h2>
            <div class="flex gap-2 items-center">
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
            </div>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded text-center">
                        <div class="text-2xl font-bold text-blue-800">{{ number_format($grandTotal, 2) }}</div>
                        <div class="text-sm text-blue-600">Total Inventory Value</div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded text-center">
                        <div class="text-2xl font-bold text-yellow-800">{{ $lowStock }}</div>
                        <div class="text-sm text-yellow-600">Low / Negative Stock Items</div>
                    </div>
                    <div class="bg-red-50 p-4 rounded text-center">
                        <div class="text-2xl font-bold text-red-800">{{ $zeroStock }}</div>
                        <div class="text-sm text-red-600">Zero / Negative Stock Items</div>
                    </div>
                </div>

                @if($grandTotal == 0)
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded mb-4 text-sm">
                    <strong>Note:</strong> Inventory value shows 0 because <code>avg_cost</code> is not populated for any part.
                    Run <code>php artisan rde:calculate-costs</code> to calculate FIFO/AVG costs from transaction history.
                </div>
                @endif

                <div class="space-y-4">
                    @forelse($parts as $group)
                    <div x-data="{ open: false }" class="border rounded">
                        <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 bg-gray-50 hover:bg-gray-100 text-left">
                            <div class="flex items-center gap-6 text-sm font-medium">
                                <span class="font-mono w-28">{{ $group->account_code }}</span>
                                <span class="text-gray-600 w-20 text-right">{{ number_format($group->part_count) }} parts</span>
                                <span class="text-gray-600 w-24 text-right">{{ number_format($group->total_qty, 2) }} units</span>
                                <span class="w-28 text-right font-semibold {{ $group->total_value > 0 ? 'text-green-700' : 'text-gray-400' }}">
                                    Rp {{ number_format($group->total_value, 0, ',', '.') }}
                                </span>
                            </div>
                            <svg class="w-4 h-4 transition-transform text-gray-400" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" class="border-t">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left font-medium text-gray-600">Part#</th>
                                        <th class="px-4 py-2 text-left font-medium text-gray-600">Description</th>
                                        <th class="px-4 py-2 text-right font-medium text-gray-600">Stock Qty</th>
                                        <th class="px-4 py-2 text-right font-medium text-gray-600">Avg Cost</th>
                                        <th class="px-4 py-2 text-right font-medium text-gray-600">Last Cost</th>
                                        <th class="px-4 py-2 text-right font-medium text-gray-600">Value</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($group->details as $part)
                                    <tr class="even:bg-gray-50">
                                        <td class="px-4 py-2 font-mono">{{ $part->part_number }}</td>
                                        <td class="px-4 py-2 text-gray-600">{{ $part->description }}</td>
                                        <td class="px-4 py-2 text-right {{ $part->stock_qty < 0 ? 'text-red-600 font-semibold' : '' }}">{{ number_format($part->stock_qty, 2) }}</td>
                                        <td class="px-4 py-2 text-right">{{ $part->avg_cost > 0 ? number_format($part->avg_cost, 2) : '-' }}</td>
                                        <td class="px-4 py-2 text-right">{{ $part->last_cost > 0 ? number_format($part->last_cost, 2) : '-' }}</td>
                                        <td class="px-4 py-2 text-right font-semibold">{{ number_format(($part->stock_qty ?? 0) * ($part->avg_cost ?? 0), 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-gray-500 py-6">No stock data.</p>
                    @endforelse
                </div>

                <div class="mt-6 p-4 bg-gray-50 rounded border text-sm text-gray-600">
                    <strong>Legend:</strong>
                    <span class="ml-4"><strong>Total Value</strong> = Stock Qty &times; Avg Cost (per account code group)</span>
                    <span class="ml-4"><strong>Part Count</strong> = number of part items in this account code</span>
                    <span class="ml-4"><strong>Stock Qty</strong> = total inventory quantity across all parts in the group</span>
                    <span class="ml-4 text-red-600">Red qty</span> = negative stock (possible data issue)
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
