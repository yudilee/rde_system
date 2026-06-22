<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Transaction: ' . $detail->voucher_number }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <div class="grid grid-cols-2 gap-4">
                    <div><span class="font-semibold">Voucher Number:</span> {{ $detail->voucher_number }}</div>
                    <div><span class="font-semibold">Voucher Date:</span> {{ $detail->voucher_date ? \Carbon\Carbon::parse($detail->voucher_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">Transaction Type 1:</span> {{ $detail->transaction_type1 }}</div>
                    <div><span class="font-semibold">Transaction Type 2:</span> {{ $detail->transaction_type2 }}</div>
                    <div><span class="font-semibold">Reference Voucher:</span> {{ $detail->reference_voucher }}</div>
                    <div><span class="font-semibold">Part Number:</span> {{ $detail->part_number }}</div>
                    <div><span class="font-semibold">Description:</span> {{ $detail->description }}</div>
                    <div><span class="font-semibold">Quantity:</span> {{ number_format($detail->quantity, 2) }}</div>
                    <div><span class="font-semibold">Unit Price:</span> {{ number_format($detail->unit_price, 2) }}</div>
                    <div><span class="font-semibold">Discount:</span> {{ number_format($detail->discount_percent, 2) }}%</div>
                    <div><span class="font-semibold">Net Price:</span> {{ number_format($detail->net_price, 2) }}</div>
                    <div><span class="font-semibold">Amount:</span> {{ number_format($detail->amount, 2) }}</div>
                    <div><span class="font-semibold">Account Code:</span> {{ $detail->account_code }}</div>
                    <div><span class="font-semibold">Job Number:</span> {{ $detail->job_number }}</div>
                    <div><span class="font-semibold">Status:</span> {{ $detail->status }}</div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('transactions.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
                    @if(in_array($detail->transaction_type2, ['11', '18']))
                    <a href="{{ route('transactions.print-invoice', ['voucher_number' => $detail->voucher_number, 'type' => $detail->transaction_type2]) }}" class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">Print Invoice</a>
                    @elseif(in_array($detail->transaction_type2, ['10', '11']))
                    <a href="{{ route('transactions.print-do', ['voucher_number' => $detail->voucher_number, 'type' => $detail->transaction_type2]) }}" class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">Print DO</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
