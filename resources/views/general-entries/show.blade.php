<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">General Entry: {{ $generalEntry->bank_note }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('general-entries.edit', $generalEntry) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('general-entries.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">General Entry Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Bank Note</span><p>{{ $generalEntry->bank_note }}</p></div>
                    <div><span class="text-gray-500 text-sm">Giro Number</span><p class="font-mono">{{ $generalEntry->giro_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Account1</span><p class="font-mono">{{ $generalEntry->account1 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Account2</span><p class="font-mono">{{ $generalEntry->account2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Entry Date</span><p>{{ $generalEntry->entry_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Amount</span><p>{{ number_format($generalEntry->amount, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Is Debit</span><p>{{ $generalEntry->is_debit ? 'Yes' : 'No' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Notes</span><p>{{ $generalEntry->notes }}</p></div>
                    <div><span class="text-gray-500 text-sm">Cancel Code</span><p>{{ $generalEntry->cancel_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Cancel Date</span><p>{{ $generalEntry->cancel_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Memo Notes</span><p>{{ $generalEntry->memo_notes }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
