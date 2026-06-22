<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionStage extends Model
{
    use HasFactory;

    protected $table = 'production_stages';

    protected $fillable = [
        'code',
        'name',
        'sequence',
        'color',
        'department',
        'is_start',
        'is_terminal',
        'stage_type',
        'planned_days',
        'notify_roles',
    ];

    protected $casts = [
        'is_start'     => 'boolean',
        'is_terminal'  => 'boolean',
        'notify_roles' => 'array',
    ];

    public function transitionsFrom(): HasMany
    {
        return $this->hasMany(ProductionStageTransition::class, 'from_stage_id');
    }

    public function transitionsTo(): HasMany
    {
        return $this->hasMany(ProductionStageTransition::class, 'to_stage_id');
    }

    public function jobUnits(): HasMany
    {
        return $this->hasMany(JobUnit::class, 'stage_id');
    }
}
