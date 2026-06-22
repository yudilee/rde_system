<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Account: {{ $account->account_code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('accounts.edit', $account) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('accounts.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Account Code</span><p class="font-mono font-semibold">{{ $account->account_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description</span><p>{{ $account->description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Transaction Code</span><p class="font-mono">{{ $account->transaction_code }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
