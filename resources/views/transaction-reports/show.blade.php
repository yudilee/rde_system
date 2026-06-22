<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transaction Report: {{ $transactionReport->voucher_number }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('transaction-reports.edit', $transactionReport) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('transaction-reports.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Transaction Report Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Transaction Type3</span><p>{{ $transactionReport->transaction_type3 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Voucher Number</span><p class="font-mono font-semibold">{{ $transactionReport->voucher_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Voucher Date</span><p>{{ $transactionReport->voucher_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Reference Voucher</span><p class="font-mono">{{ $transactionReport->reference_voucher }}</p></div>
                    <div><span class="text-gray-500 text-sm">Vendor Code</span><p>{{ $transactionReport->vendor_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Vendor Name</span><p>{{ $transactionReport->vendor_name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Number</span><p>{{ $transactionReport->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $transactionReport->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Unit</span><p>{{ $transactionReport->job_unit }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sparepart Amount</span><p>{{ number_format($transactionReport->sparepart_amount, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Tax Type</span><p>{{ $transactionReport->tax_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Tax Amount</span><p>{{ number_format($transactionReport->tax_amount, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Total Amount</span><p>{{ number_format($transactionReport->total_amount, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $transactionReport->status }}</p></div>
                    <div><span class="text-gray-500 text-sm">Notes</span><p>{{ $transactionReport->notes }}</p></div>
                    <div><span class="text-gray-500 text-sm">Operator Code</span><p>{{ $transactionReport->operator_code }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
