<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Inventory Transactions' }}</h2>
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <form method="GET" action="{{ url()->current() }}" class="flex gap-2 flex-wrap">
                        @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        @if(request('direction'))
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                        @endif
                        <select name="type" class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Types</option>
                            <option value="00" {{ ($type ?? '') == '00' ? 'selected' : '' }}>Receipt</option>
                            <option value="10" {{ ($type ?? '') == '10' ? 'selected' : '' }}>Transfer</option>
                            <option value="11" {{ ($type ?? '') == '11' ? 'selected' : '' }}>Sales</option>
                            <option value="20" {{ ($type ?? '') == '20' ? 'selected' : '' }}>Adjustment+</option>
                            <option value="21" {{ ($type ?? '') == '21' ? 'selected' : '' }}>Adjustment-</option>
                            <option value="22" {{ ($type ?? '') == '22' ? 'selected' : '' }}>Scrapping</option>
                        </select>
                        <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}" class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <input type="date" name="date_to" value="{{ $dateTo ?? '' }}" class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search part number..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Filter</button>
                    </form>
                </div>
                <div class="mb-4 p-3 bg-gray-50 rounded flex gap-2 items-center">
                    <span class="text-sm font-semibold text-gray-600">Print:</span>
                    <a href="{{ route('transactions.print-invoice', ['type' => '11']) }}" class="text-blue-600 hover:underline text-sm">Recent Invoices</a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('transactions.print-do', ['type' => '10']) }}" class="text-green-600 hover:underline text-sm">Recent DOs</a>
                    <span class="text-gray-300 mx-2">|</span>
                    <form method="GET" action="{{ route('transactions.print-invoice') }}" class="inline-flex gap-1">
                        <input type="text" name="voucher_number" placeholder="Voucher #" class="rounded border-gray-300 text-sm w-28">
                        <input type="hidden" name="type" value="11">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs">Invoice</button>
                    </form>
                    <form method="GET" action="{{ route('transactions.print-do') }}" class="inline-flex gap-1">
                        <input type="text" name="voucher_number" placeholder="Voucher #" class="rounded border-gray-300 text-sm w-28">
                        <input type="hidden" name="type" value="10">
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white px-2 py-1 rounded text-xs">DO</button>
                    </form>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="voucher_date" label="Date" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="voucher_number" label="Voucher#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="transaction_type2" label="Type" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="part_number" label="Part#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="description" label="Description" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase"><x-sort-link field="quantity" label="Qty" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase"><x-sort-link field="unit_price" label="Unit Price" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase"><x-sort-link field="amount" label="Amount" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $t)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $t->voucher_date ? \Carbon\Carbon::parse($t->voucher_date)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $t->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $t->transaction_type2 }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $t->part_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $t->description }}</td>
                            <td class="px-4 py-3 text-sm text-right font-semibold {{ $t->transaction_type1 == 'I' ? 'text-green-600' : ($t->transaction_type1 == 'O' ? 'text-red-600' : '') }}">{{ number_format($t->quantity, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($t->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($t->amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-center">
                                <a href="{{ route('transactions.show', $t) }}" class="text-blue-600 hover:underline">Show</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">No transactions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $transactions->appends(['search' => $search ?? '', 'type' => $type ?? '', 'date_from' => $dateFrom ?? '', 'date_to' => $dateTo ?? ''])->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
