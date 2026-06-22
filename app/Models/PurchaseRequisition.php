<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;
use App\Traits\HasWorkflowState;

class PurchaseRequisition extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity, HasWorkflowState;

    protected $table = 'purchase_requisitions';
    protected $guarded = [];

    protected $casts = [
        'voucher_date'    => 'date',
        'requisition_date'=> 'date',
        'submitted_at'    => 'datetime',
        'approved_at'     => 'datetime',
    ];

    protected array $sortable = ['voucher_number', 'voucher_date', 'part_number', 'quantity', 'status'];

    public function workflowStates(): array
    {
        return [
            'draft'     => ['label' => 'Draft',     'color' => 'gray',   'icon' => 'document',     'terminal' => false],
            'submitted' => ['label' => 'Submitted',  'color' => 'blue',   'icon' => 'paper-airplane','terminal' => false],
            'approved'  => ['label' => 'Approved',   'color' => 'green',  'icon' => 'check-circle', 'terminal' => false],
            'ordered'   => ['label' => 'Ordered',    'color' => 'purple', 'icon' => 'shopping-cart', 'terminal' => false],
            'fulfilled' => ['label' => 'Fulfilled',  'color' => 'teal',   'icon' => 'check-badge',  'terminal' => true],
            'rejected'  => ['label' => 'Rejected',   'color' => 'red',    'icon' => 'x-circle',     'terminal' => true],
            'cancelled' => ['label' => 'Cancelled',  'color' => 'gray',   'icon' => 'x-circle',     'terminal' => true],
        ];
    }

    public function allowedTransitions(): array
    {
        return [
            'draft' => [
                ['to' => 'submitted', 'label' => 'Submit for Approval', 'color' => 'blue',  'icon' => 'paper-airplane'],
                ['to' => 'cancelled', 'label' => 'Cancel',              'color' => 'gray',  'icon' => 'x-mark'],
            ],
            'submitted' => [
                ['to' => 'approved',  'label' => 'Approve',             'color' => 'green', 'icon' => 'check', 'roles' => ['admin', 'manager', 'supervisor']],
                ['to' => 'rejected',  'label' => 'Reject',              'color' => 'red',   'icon' => 'x-mark', 'roles' => ['admin', 'manager', 'supervisor']],
            ],
            'approved' => [
                ['to' => 'ordered',   'label' => 'Mark as Ordered (PO Created)', 'color' => 'purple', 'icon' => 'shopping-cart'],
            ],
            'ordered' => [
                ['to' => 'fulfilled', 'label' => 'Mark Fulfilled',      'color' => 'teal',  'icon' => 'check-badge'],
            ],
            'fulfilled' => [],
            'rejected'  => [
                ['to' => 'draft',     'label' => 'Revise & Resubmit',   'color' => 'blue',  'icon' => 'arrow-path'],
            ],
            'cancelled' => [],
        ];
    }

    public function afterTransitionToSubmitted($fromState, $reason, $metadata)
    {
        app(\App\Services\ApprovalWorkflowService::class)->submit($this);
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_number', 'part_number');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvalRequests()
    {
        return $this->morphMany(ApprovalRequest::class, 'document');
    }
}
