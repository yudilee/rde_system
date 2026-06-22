<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;
use App\Traits\HasWorkflowState;

class JobOrder extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity, HasWorkflowState;

    protected $table = 'job_orders';

    protected $guarded = [];

    protected array $sortable = ['job_number', 'job_type', 'job_date', 'customer_code', 'status'];

    protected $casts = [
        'job_date'      => 'date',
        'delivery_date' => 'date',
        'confirmed_at'  => 'datetime',
    ];

    // ── Workflow States ──────────────────────────────────────────────────────
    public function workflowStates(): array
    {
        return [
            'draft'         => ['label' => 'Draft',         'color' => 'gray',   'icon' => 'document',     'terminal' => false],
            'confirmed'     => ['label' => 'Confirmed',      'color' => 'blue',   'icon' => 'check-circle', 'terminal' => false],
            'in_production' => ['label' => 'In Production',  'color' => 'amber',  'icon' => 'cog',          'terminal' => false],
            'on_hold'       => ['label' => 'On Hold',        'color' => 'orange', 'icon' => 'pause-circle', 'terminal' => false],
            'completed'     => ['label' => 'Completed',      'color' => 'green',  'icon' => 'check-badge',  'terminal' => false],
            'delivered'     => ['label' => 'Delivered',      'color' => 'teal',   'icon' => 'truck',        'terminal' => true],
            'cancelled'     => ['label' => 'Cancelled',      'color' => 'red',    'icon' => 'x-circle',     'terminal' => true],
        ];
    }

    public function allowedTransitions(): array
    {
        return [
            'draft' => [
                ['to' => 'confirmed',      'label' => 'Confirm Order',    'color' => 'blue',   'icon' => 'check'],
                ['to' => 'cancelled',      'label' => 'Cancel',           'color' => 'red',    'icon' => 'x-mark'],
            ],
            'confirmed' => [
                ['to' => 'in_production',  'label' => 'Start Production', 'color' => 'amber',  'icon' => 'play'],
                ['to' => 'cancelled',      'label' => 'Cancel',           'color' => 'red',    'icon' => 'x-mark', 'roles' => ['admin', 'manager']],
            ],
            'in_production' => [
                ['to' => 'on_hold',        'label' => 'Put on Hold',      'color' => 'orange', 'icon' => 'pause'],
                ['to' => 'completed',      'label' => 'Mark Completed',   'color' => 'green',  'icon' => 'check-badge'],
            ],
            'on_hold' => [
                ['to' => 'in_production',  'label' => 'Resume Production','color' => 'amber',  'icon' => 'play'],
                ['to' => 'cancelled',      'label' => 'Cancel',           'color' => 'red',    'icon' => 'x-mark', 'roles' => ['admin', 'manager']],
            ],
            'completed' => [
                ['to' => 'delivered',      'label' => 'Mark Delivered',   'color' => 'teal',   'icon' => 'truck'],
            ],
            'delivered' => [],
            'cancelled' => [],
        ];
    }

    public function afterTransitionToConfirmed($fromState, $reason, $metadata)
    {
        // 1. Explode BOM
        if (config('queue.default') === 'sync') {
            app(\App\Services\BomExplosionService::class)->explode($this);
        } else {
            \App\Jobs\ExplodeBomJob::dispatch($this);
        }

        // 2. Generate default Job Units if not already created
        if ($this->units()->count() === 0) {
            $startStage = \App\Models\ProductionStage::where('is_start', true)->first();
            $unitsCount = $this->units > 0 ? $this->units : 1;
            for ($i = 1; $i <= $unitsCount; $i++) {
                $this->units()->create([
                    'unit_number'      => $this->job_number . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'status'           => 'W', // Waiting
                    'stage_id'         => $startStage?->id,
                    'stage_entered_at' => now(),
                ]);
            }
        }
    }

    // ── Relationships ────────────────────────────────────────────────────────
    public function details()
    {
        return $this->hasMany(JobDetail::class, 'job_number', 'job_number');
    }

    public function units()
    {
        return $this->hasMany(JobUnit::class, 'job_number', 'job_number');
    }

    public function timeline()
    {
        return $this->morphMany(TimelineEntry::class, 'timelineable');
    }
}
