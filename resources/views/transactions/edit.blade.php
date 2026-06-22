<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Transaction</h2>
            <a href="{{ route('transactions.show', $detail) }}" class="text-blue-600 hover:underline">&larr; Back</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('transactions.update', $detail) }}">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Transaction Type</label>
                            <select name="transaction_type2" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                @foreach(['00'=>'Receipt','09'=>'Vendor Retour','10'=>'Transfer','11'=>'Sales','18'=>'Sales Retour','19'=>'Transfer Retour','20'=>'Adjustment +','21'=>'Adjustment -','22'=>'Scrapping'] as $val => $label)
                                <option value="{{ $val }}" {{ $detail->transaction_type2 == $val ? 'selected' : '' }}>{{ $label }} ({{ $val }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Voucher Number</label>
                            <input type="text" name="voucher_number" value="{{ $detail->voucher_number }}" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Voucher Date</label>
                            <input type="date" name="voucher_date" value="{{ $detail->voucher_date?->format('Y-m-d') }}" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Part Number</label>
                            <select name="part_number" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                @foreach($parts as $p)
                                <option value="{{ $p->part_number }}" {{ $detail->part_number == $p->part_number ? 'selected' : '' }}>{{ $p->part_number }} - {{ $p->description }} (Stock: {{ $p->stock_qty }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <input type="text" name="description" value="{{ $detail->description }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Quantity</label>
                            <input type="number" step="0.01" name="quantity" value="{{ $detail->quantity }}" required class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Unit Price</label>
                            <input type="number" step="0.01" name="unit_price" value="{{ $detail->unit_price }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Net Price</label>
                            <input type="number" step="0.01" name="net_price" value="{{ $detail->net_price }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Amount</label>
                            <input type="number" step="0.01" name="amount" value="{{ $detail->amount }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Job Number</label>
                            <select name="job_number" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- None --</option>
                                @foreach($jobOrders as $j)
                                <option value="{{ $j->job_number }}" {{ $detail->job_number == $j->job_number ? 'selected' : '' }}>{{ $j->job_number }} - {{ $j->description }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Reference Voucher</label>
                            <input type="text" name="reference_voucher" value="{{ $detail->reference_voucher }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-2">
                        <a href="{{ route('transactions.show', $detail) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 px-4 rounded">Cancel</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">Update Transaction</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
