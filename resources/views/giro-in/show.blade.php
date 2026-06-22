<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Giro In: {{ $giroIn->giro_number }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('giro-in.edit', $giroIn) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('giro-in.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Giro Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Bank Note</span><p class="font-mono font-semibold">{{ $giroIn->bank_note }}</p></div>
                    <div><span class="text-gray-500 text-sm">Giro Number</span><p class="font-mono">{{ $giroIn->giro_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Bank Name</span><p>{{ $giroIn->bank_name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Account No</span><p class="font-mono">{{ $giroIn->account_no }}</p></div>
                    <div><span class="text-gray-500 text-sm">Account 1</span><p class="font-mono">{{ $giroIn->account1 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Account 2</span><p class="font-mono">{{ $giroIn->account2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Entry Date</span><p>{{ $giroIn->entry_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Due Date</span><p>{{ $giroIn->due_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Due Date 2</span><p>{{ $giroIn->due_date2?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Clear Date</span><p>{{ $giroIn->clear_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">From Party</span><p>{{ $giroIn->from_party }}</p></div>
                    <div><span class="text-gray-500 text-sm">Amount</span><p class="font-semibold">{{ number_format($giroIn->amount, 2) }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Status & Cancellation</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Cancel Code</span><p>{{ $giroIn->cancel_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Cancel Date</span><p>{{ $giroIn->cancel_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Reason</span><p>{{ $giroIn->reason }}</p></div>
                    <div><span class="text-gray-500 text-sm">Part Count</span><p>{{ $giroIn->part_count }}</p></div>
                    <div><span class="text-gray-500 text-sm">Is Third</span><p>{{ $giroIn->is_third }}</p></div>
                    <div><span class="text-gray-500 text-sm">Is Debit</span><p>{{ $giroIn->is_debit ? 'Yes' : 'No' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Is Ready</span><p>{{ $giroIn->is_ready }}</p></div>
                    <div><span class="text-gray-500 text-sm">Is Last</span><p>{{ $giroIn->is_last }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Notes</h3>
                <div class="grid grid-cols-1 gap-4">
                    <div><span class="text-gray-500 text-sm">Notes</span><p>{{ $giroIn->notes }}</p></div>
                    <div><span class="text-gray-500 text-sm">Memo Notes</span><p>{{ $giroIn->memo_notes }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
