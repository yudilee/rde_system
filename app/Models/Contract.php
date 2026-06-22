<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;
use App\Traits\HasWorkflowState;

class Contract extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity, HasWorkflowState;

    protected $table = 'contracts';
    protected $guarded = [];

    protected $casts = [
        'contract_date' => 'date',
        'finish_date'   => 'date',
    ];

    protected array $sortable = ['contract_number', 'contract_name', 'contract_date', 'customer_code', 'status'];

    public function workflowStates(): array
    {
        return [
            'draft'     => ['label' => 'Draft',     'color' => 'gray',  'icon' => 'document',     'terminal' => false],
            'active'    => ['label' => 'Active',     'color' => 'green', 'icon' => 'check-circle', 'terminal' => false],
            'completed' => ['label' => 'Completed',  'color' => 'teal',  'icon' => 'check-badge',  'terminal' => true],
            'cancelled' => ['label' => 'Cancelled',  'color' => 'red',   'icon' => 'x-circle',     'terminal' => true],
        ];
    }

    public function allowedTransitions(): array
    {
        return [
            'draft'     => [
                ['to' => 'active',    'label' => 'Activate Contract', 'color' => 'green', 'icon' => 'check'],
                ['to' => 'cancelled', 'label' => 'Cancel',            'color' => 'red',   'icon' => 'x-mark'],
            ],
            'active'    => [
                ['to' => 'completed', 'label' => 'Mark Completed',    'color' => 'teal',  'icon' => 'check-badge'],
                ['to' => 'cancelled', 'label' => 'Cancel',            'color' => 'red',   'icon' => 'x-mark', 'roles' => ['admin', 'manager']],
            ],
            'completed' => [],
            'cancelled' => [],
        ];
    }

    public function contractJobs()
    {
        return $this->hasMany(ContractJob::class, 'contract_number', 'contract_number');
    }
}
