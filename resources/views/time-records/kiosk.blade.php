<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Time Recording Kiosk (Shop Floor)</h2>
            <span class="text-sm font-semibold text-gray-500 font-mono" id="kiosk-clock"></span>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Start Timer Column -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-4">
                        <h3 class="font-bold text-lg text-gray-800 border-b pb-2 mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Clock In (Start Work)
                        </h3>

                        <form method="POST" action="{{ route('time-kiosk.start-stop') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="action_type" value="start">

                            <div>
                                <label for="employee_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Select Employee *</label>
                                <select name="employee_id" id="employee_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">-- Select Worker --</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->employee_code }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="job_unit_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Active Job Unit *</label>
                                <select name="job_unit_id" id="job_unit_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">-- Select Unit --</option>
                                    @foreach($jobUnits as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->unit_number }} - {{ $unit->stage->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="operation_code" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Operation Code *</label>
                                <input type="text" name="operation_code" id="operation_code" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm font-mono" placeholder="e.g. WELD-01" required>
                            </div>

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-md shadow text-sm transition flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                                Start Timer
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Active Timers Column -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-lg text-gray-800 border-b pb-3 mb-4 flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Active Timers (On the Clock)
                            </span>
                            <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $runningRecords->count() }} Active
                            </span>
                        </h3>

                        <div class="space-y-4">
                            @forelse($runningRecords as $record)
                                <div class="flex flex-wrap items-center justify-between p-4 bg-gray-50 border rounded-lg hover:shadow-sm transition gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-sm">
                                            {{ substr($record->employee->name ?? '?', 0, 2) }}
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm">{{ $record->employee->name ?? 'Unknown Worker' }}</h4>
                                            <p class="text-xs text-gray-500 font-medium mt-0.5">
                                                Unit: <span class="font-mono text-gray-700 font-bold">{{ $record->job_number }}-{{ str_pad($record->job_unit, 2, '0', STR_PAD_LEFT) }}</span> | Op: <span class="font-mono text-gray-700 font-bold">{{ $record->operation_code }}</span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-4">
                                        <!-- Realtime counter (elapsed time) -->
                                        <div class="text-right">
                                            <span class="text-sm font-bold font-mono text-indigo-600 timer-counter" data-start="{{ $record->work_date->format('Y-m-d') }} {{ $record->start_time }}">
                                                00:00:00
                                            </span>
                                            <p class="text-[10px] text-gray-400 font-semibold mt-0.5">Started at {{ substr($record->start_time, 0, 5) }}</p>
                                        </div>

                                        <form method="POST" action="{{ route('time-kiosk.start-stop') }}">
                                            @csrf
                                            <input type="hidden" name="action_type" value="stop">
                                            <input type="hidden" name="record_id" value="{{ $record->id }}">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1.5 px-3 rounded text-xs transition shadow flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H10a1 1 0 01-1-1v-4z"/></svg>
                                                Stop Work
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="py-12 text-center text-gray-400 italic text-sm">No active timers right now. Workers can clock in using the form.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Update Kiosk Digital Clock
        function updateClock() {
            const clockEl = document.getElementById('kiosk-clock');
            if (clockEl) {
                const now = new Date();
                clockEl.textContent = now.toLocaleTimeString();
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Update active timers counters
        function updateTimers() {
            const timers = document.querySelectorAll('.timer-counter');
            timers.forEach(timer => {
                const startStr = timer.getAttribute('data-start');
                const startTime = new Date(startStr.replace(/-/g, '/')); // Fix Safari date parsing
                const now = new Date();
                
                const diffMs = now - startTime;
                if (diffMs < 0) return;

                const diffSecs = Math.floor(diffMs / 1000);
                const hrs = Math.floor(diffSecs / 3600);
                const mins = Math.floor((diffSecs % 3600) / 60);
                const secs = diffSecs % 60;

                timer.textContent = 
                    String(hrs).padStart(2, '0') + ':' + 
                    String(mins).padStart(2, '0') + ':' + 
                    String(secs).padStart(2, '0');
            });
        }
        setInterval(updateTimers, 1000);
        updateTimers();
    </script>
</x-app-layout>
