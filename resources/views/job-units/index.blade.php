<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Units</h2>
            <div class="flex gap-2">
                <a href="{{ route('job-units.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Add New</a>
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
            </div>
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
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search job number, operation, status..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Search</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('job-units.batch-destroy') }}" id="batch-form">
                    @csrf
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left"><input type="checkbox" id="select-all" class="rounded border-gray-300"></th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="job_number" label="Job#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="job_type" label="Type" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="unit_number" label="Unit#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase"><x-sort-link field="status" label="Status" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Production Stage</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="operation_code" label="Operation" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="last_operation_date" label="Last Op Date" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="finish_date" label="Finish Date" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($jobUnits as $unit)
                            <tr class="even:bg-gray-50">
                                <td class="px-4 py-3"><input type="checkbox" name="ids[]" value="{{ $unit->id }}" class="rounded border-gray-300 row-checkbox"></td>
                                <td class="px-4 py-3 text-sm font-mono">{{ $unit->job_number }}</td>
                                <td class="px-4 py-3 text-sm">{{ $unit->job_type }}</td>
                                <td class="px-4 py-3 text-sm">{{ $unit->unit_number }}</td>
                                <td class="px-4 py-3 text-sm text-center">
                                    @php $labels = ['W' => 'Waiting', 'P' => 'Progress', 'F' => 'Finished']; @endphp
                                    @if($unit->status == 'W')
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-yellow-100 text-yellow-800">Waiting</span>
                                    @elseif($unit->status == 'P')
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">Progress</span>
                                    @elseif($unit->status == 'F')
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">Finished</span>
                                    @else
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">{{ $unit->status }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <form method="POST" action="{{ route('job-units.update', $unit) }}" class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <select name="stage_id" onchange="this.form.submit()" class="rounded border-gray-300 shadow-sm text-xs py-0.5">
                                            <option value="">Awaiting Start</option>
                                            @foreach($productionStages as $stage)
                                                <option value="{{ $stage->id }}" {{ $unit->stage_id == $stage->id ? 'selected' : '' }}>
                                                    {{ $stage->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-sm font-mono">{{ $unit->operation_code }}</td>
                                <td class="px-4 py-3 text-sm">{{ $unit->last_operation_date ? \Carbon\Carbon::parse($unit->last_operation_date)->format('d/m/Y') : '' }}</td>
                                <td class="px-4 py-3 text-sm">{{ $unit->finish_date ? \Carbon\Carbon::parse($unit->finish_date)->format('d/m/Y') : '' }}</td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <a href="{{ route('job-units.show', $unit) }}" class="text-blue-600 hover:underline mr-2">View</a>
                                    <a href="{{ route('job-units.edit', $unit) }}" class="text-green-600 hover:underline">Edit</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">No job units found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>

                <div class="p-4 border-t border-gray-200 flex justify-between items-center">
                    <button type="submit" form="batch-form" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm" onclick="return confirm('Delete selected job units?')">Delete Selected</button>
                    <div>{{ $jobUnits->appends(['search' => $search])->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
        });
    </script>
</x-app-layout>
