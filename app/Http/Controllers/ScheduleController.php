<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Http\Requests\ScheduleRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Schedule::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Schedule::when($search, function ($q) use ($search) {
            $q->where('job_number', 'like', "%{$search}%")
              ->orWhere('operation_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('schedules', ['Job#', 'Operation', 'Work Date', 'Work Hours', 'Status'], $rows->map(fn($r) => [$r->job_number, $r->operation_code, $r->work_date, $r->work_hours, $r->status]));
        }

        $schedules = $query->paginate(15);

        return view('schedules.index', compact('schedules', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('schedules.create');
    }

    public function store(ScheduleRequest $request)
    {
        $validated = $request->validated();
        Schedule::create($validated);

        return redirect()->route('schedules.index')->with('success', 'Schedule created successfully.');
    }

    public function show(Schedule $schedule)
    {
        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        return view('schedules.edit', compact('schedule'));
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        $validated = $request->validated();
        $schedule->update($validated);

        return redirect()->route('schedules.index')->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Schedule deleted successfully.');
    }
}
