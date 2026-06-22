<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StageChecklist extends Model
{
    use HasFactory;

    protected $table = 'stage_checklists';

    protected $fillable = [
        'transition_id',
        'item_text',
        'is_mandatory',
        'sequence',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
    ];

    public function transition(): BelongsTo
    {
        return $this->belongsTo(ProductionStageTransition::class, 'transition_id');
    }
}
