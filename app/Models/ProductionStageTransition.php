<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionStageTransition extends Model
{
    use HasFactory;

    protected $table = 'production_stage_transitions';

    protected $fillable = [
        'from_stage_id',
        'to_stage_id',
        'transition_name',
        'required_role',
        'requires_checklist',
    ];

    protected $casts = [
        'requires_checklist' => 'boolean',
    ];

    public function fromStage(): BelongsTo
    {
        return $this->belongsTo(ProductionStage::class, 'from_stage_id');
    }

    public function toStage(): BelongsTo
    {
        return $this->belongsTo(ProductionStage::class, 'to_stage_id');
    }

    public function checklist(): HasMany
    {
        return $this->hasMany(StageChecklist::class, 'transition_id')->orderBy('sequence');
    }
}
