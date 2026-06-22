<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Accounts Payable' }}</h2>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <div class="mb-4">
                    <form method="GET" action="{{ route('accounts-payable.index') }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search vendor code..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Search</button>
                    </form>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vendor Code</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Voucher#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Amount</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Paid Amount</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Balance</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($ap as $a)
                        @php $balance = $a->total_amount - $a->paid_amount; @endphp
                        <tr class="even:bg-gray-50 {{ $balance > 0 ? 'bg-yellow-50' : '' }}">
                            <td class="px-4 py-3 text-sm font-mono">{{ $a->vendor_code }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $a->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $a->voucher_date ? \Carbon\Carbon::parse($a->voucher_date)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($a->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($a->paid_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right font-semibold {{ $balance > 0 ? 'text-red-600' : 'text-green-600' }}">{{ number_format($balance, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-center">{{ $a->status }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No accounts payable found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $ap->appends(['search' => $search ?? ''])->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
