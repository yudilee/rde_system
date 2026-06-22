<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Period Closing & Cost Locking
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('warning'))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('warning') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Accounting Periods</h3>
                        <p class="text-sm text-gray-500">Run FIFO / Average costing and lock periods to prevent modifications to historical transactions.</p>
                    </div>
                    <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-4 text-sm text-indigo-700">
                        <span class="font-semibold">Current Lock Period:</span>
                        <span class="font-mono bg-indigo-100 px-2 py-1 rounded">
                            @if($closedPeriod === '000000')
                                None (All open)
                            @else
                                {{ date('F Y', mktime(0,0,0, (int)substr($closedPeriod,4,2), 1, (int)substr($closedPeriod,0,4))) }}
                            @endif
                        </span>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Period</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Trx Count</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Calculated At</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Locked At</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($periodList as $item)
                            @php
                                $year = substr($item->period, 0, 4);
                                $month = substr($item->period, 4, 2);
                                $periodLabel = date('F Y', mktime(0, 0, 0, (int)$month, 1, (int)$year));
                                $isLocked = $item->period <= $closedPeriod && $closedPeriod !== '000000';
                            @endphp
                            <tr class="{{ $isLocked ? 'bg-gray-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 font-mono">
                                    {{ $periodLabel }} ({{ $item->period }})
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($item->status === 'closed')
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Locked
                                        </span>
                                    @elseif($item->status === 'calculated')
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Calculated
                                        </span>
                                    @elseif($item->status === 'calculating')
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 animate-pulse">
                                            Calculating...
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Open
                                        </span>
                                    @endif

                                    @if($item->has_errors)
                                        <a href="{{ route('system.period-closing.errors', $item->period) }}" class="ml-2 text-xs text-amber-600 hover:text-amber-800 font-semibold underline">
                                            (Has Warnings)
                                        </a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    {{ number_format($item->transactions_processed) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                    {{ $item->calculated_at ? \Carbon\Carbon::parse($item->calculated_at)->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                    {{ $item->closed_at ? \Carbon\Carbon::parse($item->closed_at)->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                                    @if(! $isLocked)
                                        <form method="POST" action="{{ route('system.period-closing.run') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="period" value="{{ $item->period }}">
                                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-1.5 px-3 rounded text-xs">
                                                Run Cost Calculation
                                            </button>
                                        </form>

                                        @if($item->status === 'calculated')
                                            <form method="POST" action="{{ route('system.period-closing.close') }}" class="inline" onsubmit="return confirm('Are you sure you want to close and lock this period? This cannot be undone!')">
                                                @csrf
                                                <input type="hidden" name="period" value="{{ $item->period }}">
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1.5 px-3 rounded text-xs">
                                                    Close & Lock Period
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-400 font-semibold">Locked</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
