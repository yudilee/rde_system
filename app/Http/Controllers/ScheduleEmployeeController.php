<?php

namespace App\Http\Controllers;

use App\Models\ScheduleEmployee;
use App\Http\Requests\ScheduleEmployeeRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class ScheduleEmployeeController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\ScheduleEmployee::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = ScheduleEmployee::when($search, function ($q) use ($search) {
            $q->where('sequence_code', 'like', "%{$search}%")
              ->orWhere('employee_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('schedule_employees', ['Sequence Code', 'Employee Code', 'Date', 'Start', 'End'], $rows->map(fn($r) => [$r->sequence_code, $r->employee_code, $r->date, $r->start_time, $r->end_time]));
        }

        $scheduleEmployees = $query->paginate(15);

        return view('schedule-employees.index', compact('scheduleEmployees', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('schedule-employees.create');
    }

    public function store(ScheduleEmployeeRequest $request)
    {
        $validated = $request->validated();
        ScheduleEmployee::create($validated);
        return redirect()->route('schedule-employees.index')->with('success', 'Schedule Employee created successfully.');
    }

    public function show(ScheduleEmployee $scheduleEmployee)
    {
        return view('schedule-employees.show', compact('scheduleEmployee'));
    }

    public function edit(ScheduleEmployee $scheduleEmployee)
    {
        return view('schedule-employees.edit', compact('scheduleEmployee'));
    }

    public function update(ScheduleEmployeeRequest $request, ScheduleEmployee $scheduleEmployee)
    {
        $validated = $request->validated();
        $scheduleEmployee->update($validated);
        return redirect()->route('schedule-employees.index')->with('success', 'Schedule Employee updated successfully.');
    }

    public function destroy(ScheduleEmployee $scheduleEmployee)
    {
        $scheduleEmployee->delete();
        return redirect()->route('schedule-employees.index')->with('success', 'Schedule Employee deleted successfully.');
    }
}
