<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Stock History: {{ $part->part_number }} - {{ $part->description }}</h2>
            <a href="{{ route('parts.show', $part) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back to Part</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Voucher</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Job</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ref</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $t)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $t->voucher_date ? \Carbon\Carbon::parse($t->voucher_date)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $t->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $t->transaction_type2 }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($t->quantity, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($t->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($t->amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $t->job_number }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $t->reference_voucher }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No transaction history for this part.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
