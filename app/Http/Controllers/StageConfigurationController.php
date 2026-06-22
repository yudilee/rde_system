<?php

namespace App\Http\Controllers;

use App\Models\ProductionStage;
use App\Models\ProductionStageTransition;
use App\Models\StageChecklist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StageConfigurationController extends Controller
{
    public function index()
    {
        $stages = ProductionStage::orderBy('sequence')->get();
        $transitions = ProductionStageTransition::with(['fromStage', 'toStage', 'checklist'])->get();
        return view('production-stages.index', compact('stages', 'transitions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'         => 'required|string|max:20|unique:production_stages,code',
            'name'         => 'required|string|max:100',
            'sequence'     => 'required|integer',
            'color'        => 'required|string|max:7',
            'department'   => 'nullable|string|max:50',
            'is_start'     => 'nullable|boolean',
            'is_terminal'  => 'nullable|boolean',
            'stage_type'   => 'required|string|in:in_progress,qc,waiting,completed',
            'planned_days' => 'required|integer|min:0',
        ]);

        // If is_start is true, reset other stages
        if (!empty($validated['is_start'])) {
            ProductionStage::where('is_start', true)->update(['is_start' => false]);
        }

        ProductionStage::create($validated);

        return back()->with('success', 'Production stage created successfully.');
    }

    public function update(Request $request, ProductionStage $stage)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'sequence'     => 'required|integer',
            'color'        => 'required|string|max:7',
            'department'   => 'nullable|string|max:50',
            'is_start'     => 'nullable|boolean',
            'is_terminal'  => 'nullable|boolean',
            'stage_type'   => 'required|string|in:in_progress,qc,waiting,completed',
            'planned_days' => 'required|integer|min:0',
        ]);

        // If is_start is true, reset other stages
        if (!empty($validated['is_start'])) {
            ProductionStage::where('id', '!=', $stage->id)->where('is_start', true)->update(['is_start' => false]);
        }

        $stage->update($validated);

        return back()->with('success', 'Production stage updated successfully.');
    }

    public function storeTransition(Request $request)
    {
        $validated = $request->validate([
            'from_stage_id'      => 'required|integer|exists:production_stages,id',
            'to_stage_id'        => 'required|integer|exists:production_stages,id',
            'transition_name'    => 'required|string|max:100',
            'required_role'      => 'nullable|string|max:50',
            'requires_checklist' => 'nullable|boolean',
            'checklist_items'    => 'nullable|array',
            'checklist_items.*'  => 'nullable|string|max:200',
        ]);

        DB::transaction(function () use ($validated) {
            $transition = ProductionStageTransition::create([
                'from_stage_id'      => $validated['from_stage_id'],
                'to_stage_id'        => $validated['to_stage_id'],
                'transition_name'    => $validated['transition_name'],
                'required_role'      => $validated['required_role'],
                'requires_checklist' => $validated['requires_checklist'] ?? false,
            ]);

            if (!empty($validated['checklist_items']) && $transition->requires_checklist) {
                foreach ($validated['checklist_items'] as $index => $itemText) {
                    if ($itemText) {
                        StageChecklist::create([
                            'transition_id' => $transition->id,
                            'item_text'     => $itemText,
                            'is_mandatory'  => true,
                            'sequence'      => $index + 1,
                        ]);
                    }
                }
            }
        });

        return back()->with('success', 'Stage transition created successfully.');
    }

    public function destroyTransition(ProductionStageTransition $transition)
    {
        $transition->delete();
        return back()->with('success', 'Stage transition deleted successfully.');
    }
}
