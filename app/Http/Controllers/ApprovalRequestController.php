<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Services\ApprovalWorkflowService;
use Illuminate\Http\Request;

class ApprovalRequestController extends Controller
{
    protected ApprovalWorkflowService $workflowService;

    public function __construct(ApprovalWorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    public function action(Request $request, ApprovalRequest $approvalRequest)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'reason' => 'nullable|string',
        ]);

        try {
            if ($request->action === 'approve') {
                $this->workflowService->approve($approvalRequest, $request->reason);
                return back()->with('success', 'Step approved successfully.');
            } else {
                if (empty($request->reason)) {
                    return back()->with('error', 'A rejection reason is required.');
                }
                $this->workflowService->reject($approvalRequest, $request->reason);
                return back()->with('success', 'Request rejected successfully.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Action failed: ' . $e->getMessage());
        }
    }
}
