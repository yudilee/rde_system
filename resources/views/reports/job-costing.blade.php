<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Costing</h2>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-2 mb-4">
                    <input type="text" name="job_number" value="{{ $jobNumber ?? '' }}" placeholder="Search job number..." class="rounded border-gray-300 shadow-sm flex-1">
                    <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">Search</button>
                </form>
                <div class="flex justify-end mb-4">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Job #</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Description</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Material Cost</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Sales Value</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Profit/Loss</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase">Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($jobs as $j)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 font-mono">{{ $j['job_number'] ?? $j->job_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $j['job_description'] ?? $j->description }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($j['direct_materials_fifo'] ?? $j->material_cost ?? 0, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($j['sales_value'] ?? 0, 2) }}</td>
                            @php $p = ($j['profit_fifo'] ?? 0); @endphp
                            <td class="px-4 py-3 text-right {{ $p >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($p, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ $j['margin_fifo'] ?? 0 }}%</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-6 text-gray-500">No job costing data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if(!($jobNumber ?? false))
                <div class="mt-4">{{ $jobs->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
