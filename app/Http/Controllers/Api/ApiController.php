<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobOrder;
use App\Models\JobUnit;
use App\Models\TimeRecord;
use App\Models\Part;
use App\Models\StockTake;
use App\Models\TimelineEntry;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    /**
     * GET /api/jobs
     * Active job list.
     */
    public function jobs(Request $request)
    {
        $jobs = JobOrder::whereIn('status', ['confirmed', 'in_production'])->get();

        return response()->json([
            'success' => true,
            'data' => $jobs
        ]);
    }

    /**
     * GET /api/jobs/{id}/units
     * Job units with stages.
     */
    public function jobUnits(Request $request, $id)
    {
        $job = JobOrder::findOrFail($id);
        $units = JobUnit::where('job_number', $job->job_number)
            ->with('stage')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $units
        ]);
    }

    /**
     * PATCH /api/job-units/{id}/stage
     * Update stage (for kiosk).
     */
    public function updateJobUnitStage(Request $request, $id)
    {
        $request->validate([
            'stage_id'      => 'nullable|integer|exists:production_stages,id',
            'transition_id' => 'nullable|integer|exists:production_stage_transitions,id',
            'checklist'     => 'nullable|array',
            'notes'         => 'nullable|string',
        ]);

        $unit = JobUnit::findOrFail($id);

        if ($request->has('transition_id')) {
            $transition = \App\Models\ProductionStageTransition::with('toStage')->findOrFail($request->transition_id);

            if ($unit->stage_id !== $transition->from_stage_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid transition: Unit is not in the correct stage.'
                ], 422);
            }

            if ($transition->required_role) {
                $user = auth()->user();
                if (!$user || $user->role !== $transition->required_role) {
                    return response()->json([
                        'success' => false,
                        'message' => "Only a {$transition->required_role} can perform this action."
                    ], 403);
                }
            }

            if ($transition->requires_checklist) {
                $mandatoryItems = $transition->checklist()->where('is_mandatory', true)->get();
                $tickedItems = $request->input('checklist', []);

                foreach ($mandatoryItems as $item) {
                    if (!in_array($item->id, $tickedItems)) {
                        return response()->json([
                            'success' => false,
                            'message' => "Mandatory checklist item not completed: '{$item->item_text}'"
                        ], 422);
                    }
                }
            }

            DB::transaction(function () use ($unit, $transition, $request) {
                $oldStageName = $unit->stage?->name ?? 'None';
                $newStage = $transition->toStage;

                $plannedCompletion = $newStage->planned_days > 0 
                    ? now()->addDays($newStage->planned_days)->toDateString() 
                    : null;

                $unit->update([
                    'stage_id'                => $newStage->id,
                    'stage_entered_at'        => now(),
                    'planned_completion_date' => $plannedCompletion,
                    'status'                  => $newStage->is_terminal ? 'F' : 'P',
                ]);

                $notesHtml = $request->notes ? "<br><span class='italic text-gray-500'>Note: \"{$request->notes}\"</span>" : "";
                TimelineEntry::create([
                    'timelineable_type' => JobUnit::class,
                    'timelineable_id'   => $unit->id,
                    'user_id'           => auth()->id(),
                    'type'              => 'status_change',
                    'content'           => "Stage advanced from <strong>{$oldStageName}</strong> to <strong>{$newStage->name}</strong> (Action: {$transition->transition_name}){$notesHtml}",
                ]);

                if ($unit->jobOrder) {
                    TimelineEntry::create([
                        'timelineable_type' => JobOrder::class,
                        'timelineable_id'   => $unit->jobOrder->id,
                        'user_id'           => auth()->id(),
                        'type'              => 'system_log',
                        'content'           => "Unit #{$unit->unit_number} advanced to stage: <strong>{$newStage->name}</strong>",
                    ]);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Job unit stage advanced successfully.',
                'data' => $unit->load('stage')
            ]);
        }

        if ($request->has('stage_id')) {
            $newStage = \App\Models\ProductionStage::findOrFail($request->stage_id);
            $oldStageName = $unit->stage?->name ?? 'None';

            $plannedCompletion = $newStage->planned_days > 0 
                ? now()->addDays($newStage->planned_days)->toDateString() 
                : null;

            $unit->update([
                'stage_id'                => $newStage->id,
                'stage_entered_at'        => now(),
                'planned_completion_date' => $plannedCompletion,
                'status'                  => $newStage->is_terminal ? 'F' : 'P',
            ]);

            TimelineEntry::create([
                'timelineable_type' => JobUnit::class,
                'timelineable_id'   => $unit->id,
                'user_id'           => auth()->id(),
                'type'              => 'status_change',
                'content'           => "Stage changed from <strong>{$oldStageName}</strong> to <strong>{$newStage->name}</strong> via API",
            ]);

            if ($unit->jobOrder) {
                TimelineEntry::create([
                    'timelineable_type' => JobOrder::class,
                    'timelineable_id'   => $unit->jobOrder->id,
                    'user_id'           => auth()->id(),
                    'type'              => 'system_log',
                    'content'           => "Unit #{$unit->unit_number} stage changed to: <strong>{$newStage->name}</strong>",
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Job unit stage updated successfully.',
                'data' => $unit->load('stage')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Either stage_id or transition_id is required.'
        ], 422);
    }

    /**
     * POST /api/time-records
     * Clock in/out (for kiosk).
     */
    public function timeRecords(Request $request)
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

            $active = TimeRecord::where('employee_id', $employee->id)
                ->where(function($q) {
                    $q->whereNull('stop_time')->orWhere('stop_time', '');
                })->first();

            if ($active) {
                return response()->json([
                    'success' => false,
                    'message' => "Employee {$employee->name} already has a running timer."
                ], 422);
            }

            $record = TimeRecord::create([
                'employee_id'   => $employee->id,
                'employee_code' => $employee->employee_code,
                'job_number'    => $jobUnit->job_number,
                'job_type'      => $jobUnit->job_type,
                'job_unit'      => (int) substr($jobUnit->unit_number, -2),
                'operation_code'=> $request->operation_code,
                'work_date'     => now()->toDateString(),
                'start_time'    => now()->format('H:i:s'),
                'stop_time'     => null,
                'work_hours'    => 0.00,
                'rate_at_time'  => $employee->rate_hourly,
                'labor_cost'    => 0.00,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Timer started for {$employee->name}.",
                'data' => $record
            ]);
        } else {
            $record = TimeRecord::findOrFail($request->record_id);

            $workDate = $record->work_date instanceof \DateTimeInterface ? $record->work_date->format('Y-m-d') : $record->work_date;
            $startTime = \Carbon\Carbon::parse($workDate . ' ' . $record->start_time);
            $stopTime = now();

            $hours = round($startTime->diffInMinutes($stopTime) / 60, 2);
            if ($hours < 0.01) {
                $hours = 0.01;
            }

            $laborCost = $hours * $record->rate_at_time;

            $record->update([
                'stop_time'  => $stopTime->format('H:i:s'),
                'work_hours' => $hours,
                'labor_cost' => $laborCost,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Timer stopped. Total hours: {$hours}.",
                'data' => $record
            ]);
        }
    }

    /**
     * GET /api/parts/{part}/stock
     * Real-time stock level.
     */
    public function partStock($partIdOrNumber)
    {
        $part = Part::where('id', $partIdOrNumber)
            ->orWhere('part_number', $partIdOrNumber)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'id'          => $part->id,
                'part_number' => $part->part_number,
                'description' => $part->description,
                'stock_qty'   => $part->stock_qty,
                'min_stock'   => $part->min_stock,
            ]
        ]);
    }

    /**
     * POST /api/stock-takes/{id}/count
     * Submit physical count (for mobile scan).
     */
    public function stockTakeCount(Request $request, $id)
    {
        $request->validate([
            'physical_qty' => 'required|numeric|min:0',
        ]);

        $stockTake = StockTake::findOrFail($id);

        if ($stockTake->adjust_date !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot update a posted stock take.'
            ], 422);
        }

        $stockTake->update([
            'physical_qty' => $request->physical_qty,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Physical count updated successfully.',
            'data' => $stockTake
        ]);
    }
}
