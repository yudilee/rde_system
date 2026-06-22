<?php

namespace App\Http\Controllers;

use App\Models\TimeRecord;
use App\Http\Requests\TimeRecordRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class TimeRecordController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\TimeRecord::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = TimeRecord::when($search, function ($q) use ($search) {
            $q->where('employee_code', 'like', "%{$search}%")
              ->orWhere('job_number', 'like', "%{$search}%")
              ->orWhere('operation_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('time_records', ['Employee', 'Job#', 'Operation', 'Work Date', 'Work Hours'], $rows->map(fn($r) => [$r->employee_code, $r->job_number, $r->operation_code, $r->work_date, $r->work_hours]));
        }

        $timeRecords = $query->paginate(15);

        return view('time-records.index', compact('timeRecords', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('time-records.create');
    }

    public function store(TimeRecordRequest $request)
    {
        $validated = $request->validated();
        TimeRecord::create($validated);

        return redirect()->route('time-records.index')->with('success', 'Time Record created successfully.');
    }

    public function show(TimeRecord $timeRecord)
    {
        return view('time-records.show', compact('timeRecord'));
    }

    public function edit(TimeRecord $timeRecord)
    {
        return view('time-records.edit', compact('timeRecord'));
    }

    public function update(TimeRecordRequest $request, TimeRecord $timeRecord)
    {
        $validated = $request->validated();
        $timeRecord->update($validated);

        return redirect()->route('time-records.index')->with('success', 'Time Record updated successfully.');
    }

    public function destroy(TimeRecord $timeRecord)
    {
        $timeRecord->delete();
        return redirect()->route('time-records.index')->with('success', 'Time Record deleted successfully.');
    }

    public function kiosk()
    {
        $employees = \App\Models\Employee::orderBy('name')->get();
        $jobUnits = \App\Models\JobUnit::whereNotNull('stage_id')->orderBy('unit_number')->get();

        // Open/running records
        $runningRecords = TimeRecord::whereNull('stop_time')
            ->orWhere('stop_time', '')
            ->with('employee')
            ->get();

        return view('time-records.kiosk', compact('employees', 'jobUnits', 'runningRecords'));
    }

    public function kioskStartStop(Request $request)
    {
        $request->validate([
            'action_type'   => 'required|string|in:start,stop',
            'employee_id'   => 'required_if:action_type,start|integer|exists:employees,id',
            'job_unit_id'   => 'required_if:action_type,start|integer|exists:job_units,id',
            'operation_code'=> 'required_if:action_type,start|string|max:10',
            'record_id'     => 'required_if:action_type,stop|integer|exists:time_records,id',
        ]);

        if ($request->action_type === 'start') {
            $employee = \App\Models\Employee::findOrFail($request->employee_id);
            $jobUnit = \App\Models\JobUnit::findOrFail($request->job_unit_id);

            // Check if employee already has a running record
            $active = TimeRecord::where('employee_id', $employee->id)
                ->where(function($q) {
                    $q->whereNull('stop_time')->orWhere('stop_time', '');
                })->first();

            if ($active) {
                return back()->with('error', "Employee {$employee->name} already has a running timer.");
            }

            // Create start time record
            TimeRecord::create([
                'employee_id'   => $employee->id,
                'employee_code' => $employee->employee_code,
                'job_number'    => $jobUnit->job_number,
                'job_type'      => $jobUnit->job_type,
                'job_unit'      => (int) substr($jobUnit->unit_number, -2), // extract numeric unit
                'operation_code'=> $request->operation_code,
                'work_date'     => now()->toDateString(),
                'start_time'    => now()->format('H:i:s'),
                'stop_time'     => null,
                'work_hours'    => 0.00,
                'rate_at_time'  => $employee->rate_hourly,
                'labor_cost'    => 0.00,
            ]);

            return back()->with('success', "Timer started for {$employee->name}.");
        } else {
            $record = TimeRecord::findOrFail($request->record_id);

            $startTime = \Carbon\Carbon::parse($record->work_date->format('Y-m-d') . ' ' . $record->start_time);
            $stopTime = now();

            $hours = round($startTime->diffInMinutes($stopTime) / 60, 2);
            if ($hours < 0.01) {
                $hours = 0.01; // minimum 0.01 hours
            }

            $laborCost = $hours * $record->rate_at_time;

            $record->update([
                'stop_time'  => $stopTime->format('H:i:s'),
                'work_hours' => $hours,
                'labor_cost' => $laborCost,
            ]);

            return back()->with('success', "Timer stopped. Total hours: {$hours}.");
        }
    }
}
