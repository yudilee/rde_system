<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Vendor: {{ $vendor->vendor_code }} - {{ $vendor->name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('vendors.edit', $vendor) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('vendors.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Basic Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Code</span><p class="font-mono">{{ $vendor->vendor_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Name</span><p>{{ $vendor->name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Address</span><p>{{ $vendor->address }}</p></div>
                    <div><span class="text-gray-500 text-sm">City</span><p>{{ $vendor->city }}</p></div>
                    <div><span class="text-gray-500 text-sm">Phone</span><p>{{ $vendor->phone }}</p></div>
                    <div><span class="text-gray-500 text-sm">NPWP</span><p>{{ $vendor->npwp }}</p></div>
                    <div><span class="text-gray-500 text-sm">PKP</span><p>{{ $vendor->pkp }}</p></div>
                    <div><span class="text-gray-500 text-sm">Payment YTD</span><p>{{ number_format($vendor->payment_ytd, 2) }}</p></div>
                </div>
                @if($vendor->notes)
                <div class="mt-4 border-t pt-4">
                    <span class="text-gray-500 text-sm">Notes</span>
                    <p class="text-sm mt-1">{{ $vendor->notes }}</p>
                </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Period Balances</h3>
                @if($periodBalances->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Year</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Month</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Balance</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($periodBalances as $pb)
                        <tr class="even:bg-gray-50">
                            <td class="py-2 text-sm">{{ $pb->period_year }}</td>
                            <td class="py-2 text-sm">{{ str_pad($pb->period_month, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($pb->balance, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500 text-sm">No period balance data.</p>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Accounts Payable</h3>
                @if($apList->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Date</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Voucher</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Total</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Paid</th><th class="text-center text-xs font-medium text-gray-500 uppercase py-2">Status</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($apList as $ap)
                        <tr class="even:bg-gray-50">
                            <td class="py-2 text-sm">{{ $ap->voucher_date ? \Carbon\Carbon::parse($ap->voucher_date)->format('d/m/Y') : '' }}</td>
                            <td class="py-2 text-sm font-mono">{{ $ap->voucher_number }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($ap->total_amount, 2) }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($ap->paid_amount, 2) }}</td>
                            <td class="py-2 text-sm text-center">{{ $ap->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $apList->links() }}</div>
                @else
                <p class="text-gray-500 text-sm">No AP records.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
