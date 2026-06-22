<?php

namespace App\Http\Controllers;

use App\Models\JobUnit;
use App\Models\JobOrder;
use App\Models\TimelineEntry;
use Illuminate\Http\Request;

class JobUnitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = JobUnit::with('jobOrder')->when($search, function ($q) use ($search) {
            $q->where('job_number', 'like', "%{$search}%")
              ->orWhere('operation_code', 'like', "%{$search}%")
              ->orWhere('status', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job_units', ['Job#', 'Type', 'Unit', 'Status', 'Operation', 'Last Op Date', 'Finish Date'], $rows->map(fn($r) => [$r->job_number, $r->job_type, $r->unit_number, $r->status, $r->operation_code, $r->last_operation_date, $r->finish_date]));
        }

        $productionStages = \App\Models\ProductionStage::orderBy('sequence')->get();
        $jobUnits = $query->paginate(15);
        return view('job-units.index', compact('jobUnits', 'search', 'sort', 'direction', 'productionStages'));
    }

    public function create()
    {
        $jobOrders = JobOrder::orderBy('job_number')->get();
        return view('job-units.create', compact('jobOrders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_number' => 'required|string|max:10',
            'job_type' => 'nullable|string|max:1',
            'unit_number' => 'required|integer|min:1',
            'status' => 'nullable|string|max:1',
            'operation_code' => 'nullable|string|max:10',
            'operation_description' => 'nullable|string|max:100',
            'last_operation_date' => 'nullable|date',
            'finish_date' => 'nullable|date',
            'actual_delivery_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = $validated['status'] ?? 'W';
        JobUnit::create($validated);

        $unit = JobUnit::where('job_number', $validated['job_number'])
            ->where('unit_number', $validated['unit_number'])->first();
        if ($unit) {
            TimelineEntry::create([
                'timelineable_type' => JobUnit::class,
                'timelineable_id' => $unit->id,
                'user_id' => auth()->id(),
                'type' => 'system_log',
                'content' => "Unit #{$validated['unit_number']} created with status: {$validated['status']}",
            ]);
        }

        return redirect()->route('job-units.index')->with('success', 'Job unit created successfully.');
    }

    public function show(JobUnit $jobUnit)
    {
        $entries = TimelineEntry::where('timelineable_type', JobUnit::class)
            ->where('timelineable_id', $jobUnit->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('job-units.show', compact('jobUnit', 'entries'));
    }

    public function edit(JobUnit $jobUnit)
    {
        $jobOrders = JobOrder::orderBy('job_number')->get();
        return view('job-units.edit', compact('jobUnit', 'jobOrders'));
    }

    public function update(Request $request, JobUnit $jobUnit)
    {
        $validated = $request->validate([
            'status' => 'nullable|string|max:1',
            'stage_id' => 'nullable|integer|exists:production_stages,id',
            'operation_code' => 'nullable|string|max:10',
            'operation_description' => 'nullable|string|max:100',
            'last_operation_date' => 'nullable|date',
            'finish_date' => 'nullable|date',
            'actual_delivery_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $jobUnit->status;
        $oldStageId = $jobUnit->stage_id;
        
        $jobUnit->update($validated);

        if (isset($validated['status']) && $oldStatus !== $validated['status']) {
            TimelineEntry::create([
                'timelineable_type' => JobUnit::class,
                'timelineable_id' => $jobUnit->id,
                'user_id' => auth()->id(),
                'type' => 'status_change',
                'content' => "Status changed from {$oldStatus} to {$validated['status']}",
            ]);
        }

        if (array_key_exists('stage_id', $validated) && $oldStageId !== $jobUnit->stage_id) {
            $oldStageName = \App\Models\ProductionStage::find($oldStageId)?->name ?? 'None';
            $newStageName = $jobUnit->stage?->name ?? 'None';
            TimelineEntry::create([
                'timelineable_type' => JobUnit::class,
                'timelineable_id' => $jobUnit->id,
                'user_id' => auth()->id(),
                'type' => 'status_change',
                'content' => "Stage changed from {$oldStageName} to {$newStageName}",
            ]);
        }

        return back()->with('success', 'Job unit updated successfully.');
    }

    public function destroy(JobUnit $jobUnit)
    {
        TimelineEntry::where('timelineable_type', JobUnit::class)
            ->where('timelineable_id', $jobUnit->id)->delete();
        $jobUnit->delete();
        return redirect()->route('job-units.index')->with('success', 'Job unit deleted successfully.');
    }

    public function updateStatus(Request $request, JobUnit $jobUnit)
    {
        $request->validate(['status' => 'required|in:W,P,F']);
        $oldStatus = $jobUnit->status;
        $jobUnit->update(['status' => $request->status]);

        TimelineEntry::create([
            'timelineable_type' => JobUnit::class,
            'timelineable_id' => $jobUnit->id,
            'user_id' => auth()->id(),
            'type' => 'status_change',
            'content' => "Status changed from {$oldStatus} to {$request->status}",
        ]);

        return back()->with('success', "Status updated to {$request->status}");
    }

    public function batchDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return back()->with('error', 'No items selected.');
        }
        TimelineEntry::where('timelineable_type', JobUnit::class)
            ->whereIn('timelineable_id', $ids)->delete();
        JobUnit::whereIn('id', $ids)->delete();
        return back()->with('success', count($ids) . ' job unit(s) deleted successfully.');
    }
}
