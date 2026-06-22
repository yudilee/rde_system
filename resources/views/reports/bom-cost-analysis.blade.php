<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">BOM Cost Analysis Report</h2>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Budgeted vs. Actual Job Costs</h3>
                        <p class="text-sm text-gray-500">Analysis of budgeted materials and planned labor against actual postings.</p>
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
                                <th rowspan="2" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-r border-gray-200">Job Details</th>
                                <th rowspan="2" class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-r border-gray-200">Qty</th>
                                <th rowspan="2" class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-r border-gray-200">Status</th>
                                <th colspan="3" class="px-4 py-2 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-r border-gray-200">Material Cost</th>
                                <th colspan="3" class="px-4 py-2 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">Labor Hours</th>
                            </tr>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-r border-gray-200">Budget</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-r border-gray-200">Actual</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-r border-gray-200">Variance</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-r border-gray-200">Planned</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider border-r border-gray-200">Actual</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Variance</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($analysis as $item)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 whitespace-nowrap border-r border-gray-200">
                                        <div class="text-sm font-semibold text-indigo-600 hover:underline">
                                            <a href="{{ route('job-orders.show', $item->job_number) }}">{{ $item->job_number }}</a>
                                        </div>
                                        <div class="text-xs text-gray-900 font-medium">{{ $item->customer_name }}</div>
                                        <div class="text-xs text-gray-500 font-mono">{{ $item->job_description_code }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-semibold text-gray-700 border-r border-gray-200">
                                        {{ $item->units }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center border-r border-gray-200">
                                        <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($item->status === 'completed' || $item->status === 'delivered') bg-green-100 text-green-800 
                                            @elseif($item->status === 'in_production') bg-blue-100 text-blue-800 
                                            @elseif($item->status === 'cancelled') bg-red-100 text-red-800 
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm text-gray-900 border-r border-gray-200">
                                        {{ number_format($item->budget_material, 2) }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm text-gray-900 border-r border-gray-200">
                                        {{ number_format($item->actual_material, 2) }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-semibold border-r border-gray-200 
                                        @if($item->material_variance > 0) text-red-600 @else text-green-600 @endif">
                                        {{ $item->material_variance > 0 ? '+' : '' }}{{ number_format($item->material_variance, 2) }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm text-gray-900 border-r border-gray-200 font-mono">
                                        {{ number_format($item->planned_labor, 1) }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm text-gray-900 border-r border-gray-200 font-mono">
                                        {{ number_format($item->actual_labor, 1) }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-semibold font-mono
                                        @if($item->labor_variance > 0) text-red-600 @else text-green-600 @endif">
                                        {{ $item->labor_variance > 0 ? '+' : '' }}{{ number_format($item->labor_variance, 1) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-6 text-center text-sm text-gray-500">
                                        No active jobs or BOM analysis data found.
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
