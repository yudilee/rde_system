<?php

namespace App\Http\Controllers;

use App\Models\ApprovalWorkflow;
use App\Models\ApprovalWorkflowStep;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalWorkflowConfigurationController extends Controller
{
    public function index()
    {
        $workflows = ApprovalWorkflow::with('steps.approverUser')->get();
        $users = User::orderBy('name')->get();
        
        $documentTypes = [
            'App\Models\PurchaseRequisition' => 'Purchase Requisition',
            'App\Models\PurchaseOrderHeader' => 'Purchase Order',
        ];

        $roles = ['admin', 'manager', 'supervisor', 'operator'];

        return view('approval-workflows.index', compact('workflows', 'users', 'documentTypes', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'workflow_name' => 'required|string|max:100',
            'document_type' => 'required|string|max:80',
            'is_active'     => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        // Deactivate others for same document type if this is active
        if ($validated['is_active']) {
            ApprovalWorkflow::where('document_type', $validated['document_type'])->update(['is_active' => false]);
        }

        ApprovalWorkflow::create($validated);

        return back()->with('success', 'Approval workflow created successfully.');
    }

    public function update(Request $request, ApprovalWorkflow $workflow)
    {
        $validated = $request->validate([
            'workflow_name' => 'required|string|max:100',
            'is_active'     => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($validated['is_active']) {
            ApprovalWorkflow::where('document_type', $workflow->document_type)
                ->where('id', '!=', $workflow->id)
                ->update(['is_active' => false]);
        }

        $workflow->update($validated);

        return back()->with('success', 'Approval workflow updated successfully.');
    }

    public function storeStep(Request $request)
    {
        $validated = $request->validate([
            'workflow_id'      => 'required|integer|exists:approval_workflows,id',
            'step_number'      => 'required|integer|min:1',
            'step_name'        => 'required|string|max:100',
            'approver_role'    => 'nullable|string|max:50',
            'approver_user_id' => 'nullable|integer|exists:users,id',
            'amount_min'       => 'nullable|numeric|min:0',
            'amount_max'       => 'nullable|numeric|min:0',
            'requires_all'     => 'nullable|boolean',
        ]);

        $validated['requires_all'] = $request->has('requires_all');

        // Reorder steps if there is a conflict
        DB::transaction(function () use ($validated) {
            ApprovalWorkflowStep::where('workflow_id', $validated['workflow_id'])
                ->where('step_number', '>=', $validated['step_number'])
                ->increment('step_number');

            ApprovalWorkflowStep::create($validated);
        });

        return back()->with('success', 'Workflow step added successfully.');
    }

    public function destroyStep(ApprovalWorkflowStep $step)
    {
        DB::transaction(function () use ($step) {
            $workflowId = $step->workflow_id;
            $stepNumber = $step->step_number;

            $step->delete();

            // Reorder remaining steps
            ApprovalWorkflowStep::where('workflow_id', $workflowId)
                ->where('step_number', '>', $stepNumber)
                ->decrement('step_number');
        });

        return back()->with('success', 'Workflow step removed successfully.');
    }
}
