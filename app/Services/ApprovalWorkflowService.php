<?php

namespace App\Services;

use App\Models\ApprovalWorkflow;
use App\Models\ApprovalWorkflowStep;
use App\Models\ApprovalRequest;
use App\Models\ApprovalAction;
use App\Models\TimelineEntry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ApprovalWorkflowService
{
    /**
     * Submit a document for approval.
     */
    public function submit(Model $document): ?ApprovalRequest
    {
        $docClass = get_class($document);
        $workflow = ApprovalWorkflow::where('document_type', $docClass)
            ->where('is_active', true)
            ->first();

        // If no approval workflow is defined, auto-approve the document!
        if (!$workflow) {
            if (method_exists($document, 'transitionTo')) {
                try {
                    $document->transitionTo('approved', 'Auto-approved: No workflow configured.');
                } catch (\Exception $e) {
                    // Ignore transition error if state changes aren't configured
                }
            }
            return null;
        }

        // Get document amount
        $amount = $this->getDocumentAmount($document);

        // Find the first step that applies to this amount
        $firstStep = $workflow->steps()
            ->where(function($q) use ($amount) {
                $q->whereNull('amount_min')->orWhere('amount_min', '<=', $amount);
            })
            ->where(function($q) use ($amount) {
                $q->whereNull('amount_max')->orWhere('amount_max', '>=', $amount);
            })
            ->orderBy('step_number')
            ->first();

        if (!$firstStep) {
            // No steps match this amount -> Auto-approve!
            if (method_exists($document, 'transitionTo')) {
                $document->transitionTo('approved', 'Auto-approved: No matching workflow steps for amount.');
            }
            return null;
        }

        return DB::transaction(function () use ($workflow, $firstStep, $document, $docClass) {
            // Create the request
            $request = ApprovalRequest::create([
                'workflow_id'   => $workflow->id,
                'document_type' => $docClass,
                'document_id'   => $document->id,
                'current_step'  => $firstStep->step_number,
                'status'        => 'pending',
                'requested_by'  => Auth::id(),
            ]);

            // Transition document to submitted state if not already in that state
            if (method_exists($document, 'transitionTo') && $document->getWorkflowStatus() !== 'submitted') {
                $document->transitionTo('submitted', 'Submitted for approval workflow step: ' . $firstStep->step_name);
            }

            // Log to timeline
            TimelineEntry::create([
                'timelineable_type' => $docClass,
                'timelineable_id'   => $document->id,
                'user_id'           => Auth::id(),
                'type'              => 'system_log',
                'content'           => "Submitted for approval: Step {$firstStep->step_number} ({$firstStep->step_name}) pending.",
            ]);

            return $request;
        });
    }

    /**
     * Approve the current step.
     */
    public function approve(ApprovalRequest $request, ?string $reason = null): void
    {
        $document = $request->document;
        if (!$document) {
            throw new \RuntimeException("Linked document not found.");
        }

        $workflow = $request->workflow;
        $currentStepNo = $request->current_step;

        // Fetch current step details
        $step = $workflow->steps()->where('step_number', $currentStepNo)->first();
        if (!$step) {
            throw new \RuntimeException("Workflow step not found.");
        }

        // Validate user authority
        $user = Auth::user();
        if ($step->approver_user_id && $user->id !== $step->approver_user_id) {
            throw new \RuntimeException("You are not authorized to approve this step.");
        }
        if ($step->approver_role && $user->role !== $step->approver_role) {
            throw new \RuntimeException("You do not have the required role ({$step->approver_role}) to approve this step.");
        }

        DB::transaction(function () use ($request, $document, $workflow, $currentStepNo, $step, $user, $reason) {
            // Log action
            ApprovalAction::create([
                'approval_request_id' => $request->id,
                'step_number'         => $currentStepNo,
                'action'              => 'approved',
                'acted_by'            => $user->id,
                'reason'              => $reason,
                'created_at'          => now(),
            ]);

            // Find next step matching amount
            $amount = $this->getDocumentAmount($document);
            $nextStep = $workflow->steps()
                ->where('step_number', '>', $currentStepNo)
                ->where(function($q) use ($amount) {
                    $q->whereNull('amount_min')->orWhere('amount_min', '<=', $amount);
                })
                ->where(function($q) use ($amount) {
                    $q->whereNull('amount_max')->orWhere('amount_max', '>=', $amount);
                })
                ->orderBy('step_number')
                ->first();

            if ($nextStep) {
                // Advance to next step
                $request->update([
                    'current_step' => $nextStep->step_number,
                ]);

                TimelineEntry::create([
                    'timelineable_type' => get_class($document),
                    'timelineable_id'   => $document->id,
                    'user_id'           => $user->id,
                    'type'              => 'system_log',
                    'content'           => "Approved step {$currentStepNo} by {$user->name}. Advanced to Step {$nextStep->step_number} ({$nextStep->step_name})",
                ]);
            } else {
                // All steps completed -> Approved!
                $request->update([
                    'status'       => 'approved',
                    'completed_at' => now(),
                ]);

                if (method_exists($document, 'transitionTo')) {
                    $document->transitionTo('approved', 'Workflow completed successfully.');
                }

                TimelineEntry::create([
                    'timelineable_type' => get_class($document),
                    'timelineable_id'   => $document->id,
                    'user_id'           => $user->id,
                    'type'              => 'system_log',
                    'content'           => "Workflow fully approved. Completed by {$user->name}.",
                ]);
            }
        });
    }

    /**
     * Reject the request.
     */
    public function reject(ApprovalRequest $request, string $reason): void
    {
        $document = $request->document;
        if (!$document) {
            throw new \RuntimeException("Linked document not found.");
        }

        $workflow = $request->workflow;
        $currentStepNo = $request->current_step;

        $step = $workflow->steps()->where('step_number', $currentStepNo)->first();
        if (!$step) {
            throw new \RuntimeException("Workflow step not found.");
        }

        $user = Auth::user();
        if ($step->approver_user_id && $user->id !== $step->approver_user_id) {
            throw new \RuntimeException("You are not authorized to reject this step.");
        }
        if ($step->approver_role && $user->role !== $step->approver_role) {
            throw new \RuntimeException("You do not have the required role ({$step->approver_role}) to reject this step.");
        }

        DB::transaction(function () use ($request, $document, $currentStepNo, $user, $reason) {
            // Log action
            ApprovalAction::create([
                'approval_request_id' => $request->id,
                'step_number'         => $currentStepNo,
                'action'              => 'rejected',
                'acted_by'            => $user->id,
                'reason'              => $reason,
                'created_at'          => now(),
            ]);

            // Mark request as rejected
            $request->update([
                'status'       => 'rejected',
                'completed_at' => now(),
            ]);

            if (method_exists($document, 'transitionTo')) {
                $document->transitionTo('rejected', 'Rejected in workflow: ' . $reason);
            }

            TimelineEntry::create([
                'timelineable_type' => get_class($document),
                'timelineable_id'   => $document->id,
                'user_id'           => $user->id,
                'type'              => 'system_log',
                'content'           => "Rejected at step {$currentStepNo} by {$user->name}. Reason: \"{$reason}\"",
            ]);
        });
    }

    /**
     * Helper to retrieve total document amount.
     */
    protected function getDocumentAmount(Model $document): float
    {
        if (isset($document->total_amount)) {
            return (float) $document->total_amount;
        }
        if (isset($document->sales_amount)) {
            return (float) $document->sales_amount;
        }

        // Requisitions: qty * cost
        if (method_exists($document, 'part') && $document->part) {
            $cost = $document->part->avg_cost > 0 ? $document->part->avg_cost : $document->part->last_cost;
            return (float) ($document->quantity * $cost);
        }

        return 0.00;
    }
}
