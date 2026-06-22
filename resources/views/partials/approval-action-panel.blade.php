@php
    $approvalRequest = $document->approvalRequests()->where('status', 'pending')->first();
    $canApprove = false;
    $currentStep = null;
    if ($approvalRequest) {
        $currentStep = $approvalRequest->workflow->steps()
            ->where('step_number', $approvalRequest->current_step)
            ->first();
        if ($currentStep) {
            $user = Auth::user();
            if ($currentStep->approver_user_id) {
                $canApprove = ($user->id === $currentStep->approver_user_id);
            } elseif ($currentStep->approver_role) {
                $canApprove = ($user->role === $currentStep->approver_role);
            } else {
                $canApprove = true; // no restriction
            }
        }
    }
@endphp

@if($approvalRequest)
    <div class="bg-amber-50 border border-amber-200 rounded-lg p-6 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="text-lg font-bold text-amber-800">Pending Approval: {{ $currentStep ? $currentStep->step_name : 'Step ' . $approvalRequest->current_step }}</h3>
                <p class="text-sm text-amber-700">
                    Requested by <span class="font-semibold">{{ $approvalRequest->requester->name ?? 'System' }}</span> on {{ $approvalRequest->created_at->format('d/m/Y H:i') }}.
                    @if($currentStep && $currentStep->approver_role)
                        Requires role: <span class="font-semibold bg-amber-100 px-2 py-0.5 rounded">{{ $currentStep->approver_role }}</span>.
                    @elseif($currentStep && $currentStep->approver_user_id)
                        Requires user: <span class="font-semibold bg-amber-100 px-2 py-0.5 rounded">{{ $currentStep->approverUser->name }}</span>.
                    @endif
                </p>
            </div>
            <div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200 animate-pulse">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Awaiting Action
                </span>
            </div>
        </div>

        @if($canApprove)
            <div class="mt-4 bg-white p-4 rounded-md border border-amber-200">
                <form action="{{ route('approval-requests.action', $approvalRequest) }}" method="POST" id="approval-action-form">
                    @csrf
                    <input type="hidden" name="action" id="approval-action-input" value="approve">
                    
                    <div class="mb-4">
                        <label for="reason" class="block text-sm font-medium text-gray-700">Approval/Rejection Notes</label>
                        <textarea name="reason" id="reason" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm" placeholder="Add comments for your decision (required for Rejection)..."></textarea>
                    </div>

                    @if($currentStep && $currentStep->requires_all)
                        <div class="mb-4 text-sm text-gray-600">
                            <span class="font-semibold text-amber-800">Note:</span> This step requires all assigned approvers to approve.
                        </div>
                    @endif

                    <div class="flex gap-2">
                        <button type="submit" onclick="document.getElementById('approval-action-input').value='approve'" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded text-sm shadow-sm transition duration-150">
                            Approve Step
                        </button>
                        <button type="submit" onclick="document.getElementById('approval-action-input').value='reject'; return confirm('Are you sure you want to reject this request?')" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded text-sm shadow-sm transition duration-150">
                            Reject
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="mt-4 text-sm text-gray-600 italic">
                You do not have the required permissions to approve or reject this workflow step.
            </div>
        @endif
    </div>
@endif
