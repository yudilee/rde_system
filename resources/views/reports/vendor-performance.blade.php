<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Vendor Performance Report</h2>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Vendor Performance & Quality Metrics</h3>
                        <p class="text-sm text-gray-500">Analysis of lead times, on-time delivery rates, product returns, and price variances by vendor.</p>
                    </div>
                    <div>
                        <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Export CSV
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">Vendor</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">POs</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">Receipts</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">Avg Lead Time</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">On-Time Rate</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">Returns</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">Return Rate</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">Price Variance</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($performance as $item)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">{{ $item->name }}</div>
                                        <div class="text-xs text-gray-500 font-mono">{{ $item->vendor_code }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-700 font-mono">
                                        {{ $item->po_count }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-700 font-mono">
                                        {{ $item->gr_count }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm text-gray-900 font-mono">
                                        {{ $item->avg_lead_time !== null ? $item->avg_lead_time . ' days' : 'N/A' }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-semibold border-gray-200 font-mono">
                                        <span class="@if($item->on_time_rate >= 90) text-green-600 @elseif($item->on_time_rate >= 75) text-yellow-600 @else text-red-600 @endif">
                                            {{ number_format($item->on_time_rate, 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm text-gray-900 font-mono">
                                        {{ $item->return_count }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-semibold font-mono">
                                        <span class="@if($item->return_rate <= 2) text-green-600 @elseif($item->return_rate <= 5) text-yellow-600 @else text-red-600 @endif">
                                            {{ number_format($item->return_rate, 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-semibold font-mono">
                                        <span class="@if($item->price_variance > 0) text-red-600 @elseif($item->price_variance < 0) text-green-600 @else text-gray-600 @endif">
                                            {{ $item->price_variance > 0 ? '+' : '' }}{{ number_format($item->price_variance, 1) }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">
                                        No vendor performance data found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
