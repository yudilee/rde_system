<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Audit Logs</h2>
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200">
                    <form method="GET" action="{{ url()->current() }}" class="flex gap-2">
                        @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        @if(request('direction'))
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                        @endif
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search username, voucher, description..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Search</button>
                    </form>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="username" label="Username" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="change_date" label="Date" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="voucher_number" label="Voucher#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($auditLogs as $log)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $log->username }}</td>
                            <td class="px-4 py-3 text-sm">{{ $log->change_date ? $log->change_date->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $log->change_time }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $log->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $log->change_description }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No audit logs found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200">
                    {{ $auditLogs->appends(['search' => $search])->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
