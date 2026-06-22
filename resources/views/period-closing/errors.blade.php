<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Cost Calculation Warnings: {{ date('F Y', mktime(0,0,0, (int)substr($period,4,2), 1, (int)substr($period,0,4))) }}
            </h2>
            <a href="{{ route('system.period-closing') }}" class="text-blue-600 hover:underline">&larr; Back to Periods</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-lg text-amber-700 border-b pb-2 mb-4">Warnings and Costing Discrepancies</h3>
                
                @if(empty($errors))
                    <div class="bg-green-50 text-green-700 p-4 rounded border border-green-200">
                        No warnings or costing issues were found for this period.
                    </div>
                @else
                    <div class="space-y-4">
                        <div class="p-4 bg-amber-50 text-amber-800 rounded border border-amber-200 text-sm">
                            <span class="font-semibold">Important:</span> The following parts have warnings (e.g. negative stock balances, missing purchase prices, or cost adjustments). Please investigate these items before closing and locking the period.
                        </div>

                        <ul class="divide-y divide-gray-100 border rounded-lg overflow-hidden bg-white">
                            @foreach($errors as $item)
                                <li class="p-4 hover:bg-gray-50 flex items-start gap-3">
                                    <svg class="h-5 w-5 text-amber-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $item['part_number'] ?? 'General' }}
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1">
                                            {{ $item['error'] ?? $item['message'] ?? json_encode($item) }}
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
