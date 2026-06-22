<?php

namespace App\Http\Controllers;

use App\Models\JobUnit;
use App\Models\ProductionStage;
use App\Models\ProductionStageTransition;
use App\Models\TimelineEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductionBoardController extends Controller
{
    /**
     * Display the Kanban Board.
     */
    public function board(Request $request)
    {
        $stages = ProductionStage::orderBy('sequence')->get();
        
        // Load active job units (not delivered/archived)
        $units = JobUnit::with(['jobOrder', 'stage'])
            ->whereNotNull('stage_id')
            ->get();

        // Group units by stage id
        $groupedUnits = $stages->mapWithKeys(function($stage) use ($units) {
            return [$stage->id => $units->where('stage_id', $stage->id)];
        });

        return view('production.board', compact('stages', 'groupedUnits'));
    }

    /**
     * Get transition details (including checklist) for modal.
     */
    public function getTransitionDetails(JobUnit $unit, ProductionStageTransition $transition)
    {
        // Load checklist
        $checklist = $transition->checklist;

        return response()->json([
            'success' => true,
            'transition' => $transition,
            'checklist' => $checklist,
            'unit' => $unit,
        ]);
    }

    /**
     * Process the stage transition.
     */
    public function advance(Request $request)
    {
        $request->validate([
            'unit_id'       => 'required|integer|exists:job_units,id',
            'transition_id' => 'required|integer|exists:production_stage_transitions,id',
            'checklist'     => 'nullable|array',
            'notes'         => 'nullable|string',
        ]);

        $unit = JobUnit::findOrFail($request->unit_id);
        $transition = ProductionStageTransition::with('toStage')->findOrFail($request->transition_id);

        // 1. Validate if this transition is allowed for the unit's current stage
        if ($unit->stage_id !== $transition->from_stage_id) {
            return back()->with('error', 'Invalid transition: Unit is not in the correct stage.');
        }

        // 2. Validate role restriction if defined
        if ($transition->required_role) {
            $user = Auth::user();
            if (!$user || $user->role !== $transition->required_role) {
                return back()->with('error', "Only a {$transition->required_role} can perform this action.");
            }
        }

        // 3. Validate checklist
        if ($transition->requires_checklist) {
            $mandatoryItems = $transition->checklist()->where('is_mandatory', true)->get();
            $tickedItems = $request->input('checklist', []);

            foreach ($mandatoryItems as $item) {
                if (!in_array($item->id, $tickedItems)) {
                    return back()->with('error', "Mandatory checklist item not completed: '{$item->item_text}'");
                }
            }
        }

        DB::transaction(function () use ($unit, $transition, $request) {
            $oldStageName = $unit->stage?->name ?? 'None';
            $newStage = $transition->toStage;

            // Calculate planned completion date for the next stage based on planned_days SLA
            $plannedCompletion = $newStage->planned_days > 0 
                ? now()->addDays($newStage->planned_days)->toDateString() 
                : null;

            // Update JobUnit
            $unit->update([
                'stage_id'                => $newStage->id,
                'stage_entered_at'        => now(),
                'planned_completion_date' => $plannedCompletion,
                'status'                  => $newStage->is_terminal ? 'F' : 'P', // Finished if terminal, otherwise in Progress
            ]);

            // Log entry in unit timeline
            $notesHtml = $request->notes ? "<br><span class='italic text-gray-500'>Note: \"{$request->notes}\"</span>" : "";
            TimelineEntry::create([
                'timelineable_type' => JobUnit::class,
                'timelineable_id'   => $unit->id,
                'user_id'           => Auth::id(),
                'type'              => 'status_change',
                'content'           => "Stage advanced from <strong>{$oldStageName}</strong> to <strong>{$newStage->name}</strong> (Action: {$transition->transition_name}){$notesHtml}",
            ]);

            // Also log to Job Order timeline
            if ($unit->jobOrder) {
                TimelineEntry::create([
                    'timelineable_type' => JobOrder::class,
                    'timelineable_id'   => $unit->jobOrder->id,
                    'user_id'           => Auth::id(),
                    'type'              => 'system_log',
                    'content'           => "Unit #{$unit->unit_number} advanced to stage: <strong>{$newStage->name}</strong>",
                ]);
            }
        });

        return back()->with('success', "Unit {$unit->unit_number} advanced successfully.");
    }
}
