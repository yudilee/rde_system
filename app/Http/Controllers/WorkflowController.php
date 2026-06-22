<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    public function transition(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'document_id'   => 'required|integer',
            'to_state'      => 'required|string',
            'reason'        => 'nullable|string',
        ]);

        $docClass = $request->document_type;

        // Security check: ensure the class uses HasWorkflowState
        if (!class_exists($docClass) || !in_array(\App\Traits\HasWorkflowState::class, class_uses_recursive($docClass))) {
            return back()->with('error', 'Invalid document type or document does not support workflow.');
        }

        $document = $docClass::findOrFail($request->document_id);

        try {
            $document->transitionTo($request->to_state, $request->reason);
            return back()->with('success', 'Document transitioned to ' . $document->getStateLabel() . ' successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Transition failed: ' . $e->getMessage());
        }
    }
}
