<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;
use App\Traits\HasWorkflowState;

class PurchaseOrderHeader extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity, HasWorkflowState;

    protected $table = 'purchase_order_headers';
    protected $guarded = [];

    protected $casts = [
        'voucher_date'            => 'date',
        'expected_delivery_date'  => 'date',
    ];

    protected array $sortable = ['voucher_number', 'voucher_date', 'vendor_code'];

    public function workflowStates(): array
    {
        return [
            'draft'            => ['label' => 'Draft',            'color' => 'gray',   'icon' => 'document',     'terminal' => false],
            'submitted'        => ['label' => 'Submitted',        'color' => 'blue',   'icon' => 'paper-airplane','terminal' => false],
            'approved'         => ['label' => 'Approved',         'color' => 'green',  'icon' => 'check-circle', 'terminal' => false],
            'confirmed'        => ['label' => 'Confirmed',        'color' => 'indigo', 'icon' => 'check-circle', 'terminal' => false],
            'sent'             => ['label' => 'Sent to Vendor',    'color' => 'purple', 'icon' => 'paper-airplane','terminal' => false],
            'partial_received' => ['label' => 'Partially Received','color' => 'amber',  'icon' => 'arrow-down-tray','terminal' => false],
            'received'         => ['label' => 'Fully Received',    'color' => 'green',  'icon' => 'check-badge',  'terminal' => false],
            'invoiced'         => ['label' => 'Invoiced',          'color' => 'teal',   'icon' => 'document-text','terminal' => true],
            'rejected'         => ['label' => 'Rejected',         'color' => 'red',    'icon' => 'x-circle',     'terminal' => true],
            'cancelled'        => ['label' => 'Cancelled',         'color' => 'red',    'icon' => 'x-circle',     'terminal' => true],
        ];
    }

    public function allowedTransitions(): array
    {
        return [
            'draft' => [
                ['to' => 'submitted',        'label' => 'Submit for Approval',  'color' => 'blue',  'icon' => 'paper-airplane'],
                ['to' => 'confirmed',        'label' => 'Confirm PO',           'color' => 'indigo','icon' => 'check'],
                ['to' => 'cancelled',        'label' => 'Cancel',               'color' => 'red',   'icon' => 'x-mark'],
            ],
            'submitted' => [
                ['to' => 'approved',         'label' => 'Approve',              'color' => 'green', 'icon' => 'check', 'roles' => ['admin', 'manager', 'supervisor']],
                ['to' => 'rejected',         'label' => 'Reject',               'color' => 'red',   'icon' => 'x-mark', 'roles' => ['admin', 'manager', 'supervisor']],
            ],
            'approved' => [
                ['to' => 'confirmed',        'label' => 'Confirm PO',           'color' => 'indigo','icon' => 'check'],
            ],
            'confirmed' => [
                ['to' => 'sent',             'label' => 'Mark as Sent',         'color' => 'indigo','icon' => 'paper-airplane'],
                ['to' => 'partial_received', 'label' => 'Partial Goods Receipt','color' => 'amber', 'icon' => 'arrow-down-tray'],
                ['to' => 'received',         'label' => 'Full Goods Receipt',   'color' => 'green', 'icon' => 'check-badge'],
                ['to' => 'cancelled',        'label' => 'Cancel',               'color' => 'red',   'icon' => 'x-mark', 'roles' => ['admin', 'manager']],
            ],
            'sent' => [
                ['to' => 'partial_received', 'label' => 'Partial Goods Receipt','color' => 'amber', 'icon' => 'arrow-down-tray'],
                ['to' => 'received',         'label' => 'Full Goods Receipt',   'color' => 'green', 'icon' => 'check-badge'],
            ],
            'partial_received' => [
                ['to' => 'received',         'label' => 'Complete Receipt',     'color' => 'green', 'icon' => 'check-badge'],
            ],
            'received' => [
                ['to' => 'invoiced',         'label' => 'Create AP Invoice',    'color' => 'teal',  'icon' => 'document-text'],
            ],
            'invoiced'  => [],
            'rejected'  => [
                ['to' => 'draft',            'label' => 'Revise & Resubmit',    'color' => 'blue',  'icon' => 'arrow-path'],
            ],
            'cancelled' => [],
        ];
    }

    public function afterTransitionToSubmitted($fromState, $reason, $metadata)
    {
        app(\App\Services\ApprovalWorkflowService::class)->submit($this);
    }

    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'voucher_number', 'voucher_number');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_code', 'vendor_code');
    }

    public function approvalRequests()
    {
        return $this->morphMany(ApprovalRequest::class, 'document');
    }
}
