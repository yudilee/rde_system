<x-portal-layout>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <a href="{{ route('portal.jobs') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">&larr; Back to Active Jobs</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2 font-mono">Job Order #{{ $job->job_number }}</h1>
            <p class="text-sm text-gray-600">{{ $job->job_description_code }} &bull; Quantity: {{ $job->units }} units</p>
        </div>
        <div>
            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                @if($job->workflow_status === 'completed' || $job->workflow_status === 'delivered') bg-green-100 text-green-800 
                @elseif($job->workflow_status === 'in_production') bg-amber-100 text-amber-800 
                @elseif($job->workflow_status === 'on_hold') bg-orange-100 text-orange-800 
                @elseif($job->workflow_status === 'cancelled') bg-red-100 text-red-800 
                @else bg-gray-100 text-gray-800 @endif">
                {{ ucfirst(str_replace('_', ' ', $job->workflow_status)) }}
            </span>
        </div>
    </div>

    <!-- Overview Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Order Date</h3>
            <p class="text-lg font-bold text-gray-800">{{ $job->job_date ? $job->job_date->format('M d, Y') : 'N/A' }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Estimated Completion</h3>
            <p class="text-lg font-bold text-gray-800">{{ $job->delivery_date ? $job->delivery_date->format('M d, Y') : 'TBD' }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Production Progress</h3>
            @php
                $completedUnits = $units->filter(fn($u) => $u->stage?->is_terminal)->count();
                $totalUnits = $units->count() ?: 1;
                $pct = round(($completedUnits / $totalUnits) * 100);
            @endphp
            <div class="flex items-center space-x-2">
                <p class="text-lg font-bold text-gray-800">{{ $completedUnits }} / {{ $totalUnits }} Units Completed</p>
                <span class="text-xs bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full font-bold">{{ $pct }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5 mt-3">
                <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Units Tracker (Kanban / List format) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Unit Build Progress</h2>
                
                <div class="space-y-4">
                    @forelse($units as $unit)
                        <div class="p-4 rounded-lg bg-gray-50 border border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="font-mono font-bold text-gray-800 text-sm">{{ $unit->unit_number }}</span>
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded" style="background-color: {{ $unit->stage?->color ?? '#E5E7EB' }}20; color: {{ $unit->stage?->color ?? '#374151' }}; border: 1px solid {{ $unit->stage?->color ?? '#E5E7EB' }}30;">
                                        {{ $unit->stage?->name ?? 'Awaiting Start' }}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    @if($unit->planned_completion_date)
                                        Est. Completion: <strong class="text-gray-700">{{ $unit->planned_completion_date->format('M d, Y') }}</strong>
                                    @else
                                        Schedule pending
                                    @endif
                                </div>
                            </div>

                            <!-- Stage Step Indicator -->
                            <div class="flex items-center space-x-1 overflow-x-auto py-1">
                                @php
                                    $allStages = \App\Models\ProductionStage::orderBy('sequence')->get();
                                    $currentSequence = $unit->stage?->sequence ?? -1;
                                @endphp
                                @foreach($allStages as $s)
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full 
                                            @if($s->sequence < $currentSequence) bg-indigo-600 
                                            @elseif($s->sequence == $currentSequence) bg-indigo-400 animate-pulse 
                                            @else bg-gray-200 @endif" 
                                            title="{{ $s->name }}">
                                        </div>
                                        @if(!$loop->last)
                                            <div class="w-4 h-0.5 @if($s->sequence < $currentSequence) bg-indigo-600 @else bg-gray-200 @endif"></div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 py-4 text-center">No units assigned to this job yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Updates / Timeline Feed -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Recent Build Updates</h2>
                    <a href="{{ route('portal.jobs.timeline', $job->id) }}" class="text-xs font-semibold text-indigo-600 hover:underline">View Full Timeline</a>
                </div>

                <div class="flow-root">
                    <ul class="-mb-8">
                        @forelse($timeline as $t)
                            <li>
                                <div class="relative pb-8">
                                    @if(!$loop->last)
                                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                    @endif
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white 
                                                @if($t->type === 'status_change') bg-indigo-50 text-indigo-600
                                                @elseif($t->type === 'attachment') bg-green-50 text-green-600
                                                @else bg-gray-50 text-gray-600 @endif">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    @if($t->type === 'status_change')
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 6H16" />
                                                    @elseif($t->type === 'attachment')
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                    @else
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                    @endif
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0 pt-1.5">
                                            <p class="text-xs text-gray-500">
                                                {{ $t->created_at->format('M d, Y H:i') }}
                                            </p>
                                            <p class="text-sm text-gray-800 mt-1">
                                                {!! nl2br(e($t->content)) !!}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <p class="text-xs text-gray-500 py-4 text-center">No build updates logged yet.</p>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-portal-layout>
