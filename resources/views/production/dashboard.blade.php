<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Production Live Dashboard
            </h2>
            <div class="text-xs bg-green-100 text-green-800 font-bold px-3 py-1.5 rounded-full animate-pulse flex items-center gap-1.5">
                <span class="h-2 w-2 rounded-full bg-green-500"></span> Live Monitoring Active
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex justify-between items-center pb-4 border-b">
                <h2 class="font-bold text-2xl text-gray-800">Production Live Dashboard</h2>
                <div class="text-xs bg-green-100 text-green-800 font-bold px-3 py-1.5 rounded-full animate-pulse flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span> Live Monitoring Active
                </div>
            </div>
            <!-- Summary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Active Units -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center justify-between">
                    <div>
                        <div class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Active Job Units</div>
                        <div class="text-3xl font-extrabold text-blue-600 mt-2">{{ number_format($activeUnitsCount) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Currently in progress</div>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg text-blue-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                </div>

                <!-- Overdue Units -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center justify-between">
                    <div>
                        <div class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Overdue Units</div>
                        <div class="text-3xl font-extrabold text-red-600 mt-2">{{ number_format($overdueUnitsCount) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Exceeded SLA timeline</div>
                    </div>
                    <div class="bg-red-50 p-3 rounded-lg text-red-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- Material Shortages -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center justify-between">
                    <div>
                        <div class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Material Shortages</div>
                        <div class="text-3xl font-extrabold text-orange-600 mt-2">{{ number_format($shortageCount) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Parts with zero/low stock</div>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg text-orange-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>

                <!-- Weekly Labor -->
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center justify-between">
                    <div class="w-full">
                        <div class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Labor Hours (This Week)</div>
                        <div class="text-2xl font-extrabold text-indigo-600 mt-2">
                            {{ number_format($actualHours, 1) }} / {{ number_format($plannedHours, 1) }} hrs
                        </div>
                        @php
                            $laborProgress = $plannedHours > 0 ? min(round(($actualHours / $plannedHours) * 100), 100) : 0;
                        @endphp
                        <div class="w-full bg-gray-100 rounded-full h-2 mt-2">
                            <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $laborProgress }}%"></div>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">{{ $laborProgress }}% of total planned workload</div>
                    </div>
                </div>
            </div>

            <!-- Stages Grid (Workflow view) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89H18v3"/>
                    </svg>
                    Stages Status & Active Units
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($unitsByStage as $stageData)
                        <div class="bg-gray-50 border rounded-xl p-4 flex flex-col justify-between" style="border-top-width: 4px; border-top-color: {{ $stageData->stage->color ?? '#cbd5e1' }}">
                            <div>
                                <div class="flex justify-between items-center mb-3">
                                    <span class="font-bold text-gray-800 text-sm tracking-wide">{{ $stageData->stage->name }}</span>
                                    <span class="bg-gray-200 text-gray-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $stageData->count }}</span>
                                </div>

                                <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                                    @forelse($stageData->units as $unit)
                                        @php
                                            $isLate = false;
                                            if ($unit->planned_completion_date) {
                                                $isLate = \Carbon\Carbon::parse($unit->planned_completion_date)->isPast();
                                            }
                                        @endphp
                                        <div class="bg-white border p-3 rounded-lg shadow-sm hover:shadow-md transition text-xs space-y-1 relative {{ $isLate ? 'border-red-300 bg-red-50/10' : '' }}">
                                            <div class="flex justify-between items-center">
                                                <a href="{{ route('job-units.show', $unit) }}" class="font-bold text-blue-600 hover:underline font-mono">
                                                    {{ $unit->unit_number }}
                                                </a>
                                                @if($isLate)
                                                    <span class="bg-red-100 text-red-800 text-[10px] font-bold px-1.5 py-0.5 rounded">LATE</span>
                                                @endif
                                            </div>
                                            <div class="text-gray-700 font-semibold">{{ $unit->jobOrder->customer_name ?? 'Generic Customer' }}</div>
                                            <div class="text-gray-500 font-mono text-[10px]">{{ $unit->jobOrder->job_description_code ?? 'No Desc' }}</div>
                                            @if($unit->planned_completion_date)
                                                <div class="text-[10px] text-gray-400 mt-1">
                                                    SLA: {{ \Carbon\Carbon::parse($unit->planned_completion_date)->format('d M Y') }}
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-center py-6 text-xs text-gray-400 italic">
                                            No active units
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Material Shortages & Shop Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Shortage panel -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 overflow-hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        Critical Material Shortages
                    </h3>

                    @if($shortages->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Part Number</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Description</th>
                                        <th class="px-4 py-2 text-center text-xs font-semibold text-gray-500 uppercase">Job Unit</th>
                                        <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Qty Needed</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs">
                                    @foreach($shortages as $s)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 font-semibold font-mono text-gray-900">{{ $s->part_number }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ $s->description }}</td>
                                            <td class="px-4 py-3 text-center font-semibold text-blue-600 font-mono">
                                                {{ $s->job_number }}-{{ str_pad($s->job_unit, 2, '0', STR_PAD_LEFT) }}
                                            </td>
                                            <td class="px-4 py-3 text-right font-bold text-red-600">{{ number_format($s->quantity, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12 text-sm text-gray-400 italic">
                            All materials successfully allocated. No shortages!
                        </div>
                    @endif
                </div>

                <!-- Labor activity panel -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 overflow-hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Recent Shop Floor Work Log
                    </h3>

                    @if($recentActivity->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Operator</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Job Unit</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Operation</th>
                                        <th class="px-4 py-2 text-center text-xs font-semibold text-gray-500 uppercase">Date</th>
                                        <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Hours</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs">
                                    @foreach($recentActivity as $act)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 font-semibold text-gray-900">{{ $act->employee_name }}</td>
                                            <td class="px-4 py-3 font-mono text-blue-600 font-semibold">
                                                {{ $act->job_number }}-{{ str_pad($act->job_unit, 2, '0', STR_PAD_LEFT) }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">{{ $act->operation_desc ?: $act->operation_code }}</td>
                                            <td class="px-4 py-3 text-center text-gray-500">
                                                {{ $act->work_date ? $act->work_date->format('d/m/Y') : '' }}
                                            </td>
                                            <td class="px-4 py-3 text-right font-bold text-gray-800">{{ number_format($act->work_hours, 1) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12 text-sm text-gray-400 italic">
                            No shop floor activity recorded this week.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
