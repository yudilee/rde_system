<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalWorkflowStep extends Model
{
    protected $table = 'approval_workflow_steps';

    protected $fillable = [
        'workflow_id',
        'step_number',
        'step_name',
        'approver_role',
        'approver_user_id',
        'amount_min',
        'amount_max',
        'requires_all',
        'timeout_hours',
        'escalate_to_step',
    ];

    protected $casts = [
        'amount_min'   => 'decimal:2',
        'amount_max'   => 'decimal:2',
        'requires_all' => 'boolean',
    ];

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(ApprovalWorkflow::class, 'workflow_id');
    }

    public function approverUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_user_id');
    }
}
