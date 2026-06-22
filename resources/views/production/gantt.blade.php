<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Production Gantt Schedule</h2>
            <div class="flex gap-2">
                <a href="{{ route('production.board') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm transition flex items-center gap-1.5 shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    Kanban Board
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-lg text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
                    Job Units Timeline
                </h3>

                <div class="space-y-8">
                    @forelse($jobOrders as $job)
                        <div class="border-b pb-6 last:border-b-0 last:pb-0">
                            <!-- Job Header info -->
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <h4 class="font-bold text-gray-900 text-base">Job Order: {{ $job->job_number }}</h4>
                                    <p class="text-xs text-gray-500 font-medium">Customer: {{ $job->customer_name }} | Vehicle Type: {{ $job->vehicle_type ?? 'Microbus' }}</p>
                                </div>
                                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-1 rounded-full border border-blue-200">
                                    {{ $job->units }} Units
                                </span>
                            </div>

                            <!-- Timeline rows for each JobUnit -->
                            <div class="space-y-3 pl-4 border-l-2 border-indigo-100">
                                @foreach($job->units as $unit)
                                    @php
                                        $currentStage = $unit->stage;
                                        $percent = 0;
                                        if ($currentStage) {
                                            // Simple percentage based on sequence
                                            $percent = ($currentStage->sequence / 8) * 100;
                                        }
                                        $stageColor = $currentStage?->color ?? '#D1D5DB';
                                    @endphp
                                    <div class="flex items-center gap-4">
                                        <div class="w-32 flex-shrink-0 text-sm font-bold font-mono text-gray-800">
                                            {{ $unit->unit_number }}
                                        </div>
                                        <div class="flex-1 bg-gray-100 rounded-full h-6 overflow-hidden relative border border-gray-200 shadow-inner flex items-center">
                                            <div class="h-full rounded-full transition-all duration-500 flex items-center justify-end px-2" style="width: {{ $percent }}%; background-color: {{ $stageColor }}">
                                                <span class="text-[10px] font-bold text-white drop-shadow">
                                                    {{ $currentStage?->name ?? 'None' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="w-48 flex-shrink-0 text-xs text-gray-500 font-semibold text-right">
                                            @if($unit->planned_completion_date)
                                                Planned: {{ $unit->planned_completion_date->format('d M Y') }}
                                            @else
                                                SLA not configured
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-gray-400 italic">No active production job orders found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
