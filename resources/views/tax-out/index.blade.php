<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Tax Out (PPN Keluaran)' }}</h2>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <div class="mb-4">
                    <form method="GET" action="{{ route('tax-out.index') }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search tax voucher..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Search</button>
                    </form>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tax Voucher</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tax Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Voucher#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Voucher Date</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tax Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($taxes as $tax)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono">{{ $tax->tax_voucher }}</td>
                            <td class="px-4 py-3 text-sm">{{ $tax->tax_date ? \Carbon\Carbon::parse($tax->tax_date)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $tax->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $tax->voucher_date ? \Carbon\Carbon::parse($tax->voucher_date)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($tax->tax_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No tax out records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $taxes->appends(['search' => $search ?? ''])->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
