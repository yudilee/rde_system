<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BomLine extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bom_lines';

    protected $fillable = [
        'bom_id',
        'parent_line_id',
        'child_bom_id',
        'line_number',
        'component_type',
        'part_number',
        'description',
        'quantity',
        'unit',
        'conversion_factor',
        'stage_code',
        'material_group',
        'scrap_factor',
        'is_optional',
        'is_configurable',
        'substitute_for_id',
        'notes',
    ];

    protected $casts = [
        'quantity'          => 'decimal:4',
        'scrap_factor'      => 'decimal:4',
        'conversion_factor' => 'decimal:4',
        'is_optional'       => 'boolean',
        'is_configurable'   => 'boolean',
    ];

    public function bomHeader(): BelongsTo
    {
        return $this->belongsTo(BomHeader::class, 'bom_id');
    }

    public function parentLine(): BelongsTo
    {
        return $this->belongsTo(BomLine::class, 'parent_line_id');
    }

    public function childLines(): HasMany
    {
        return $this->hasMany(BomLine::class, 'parent_line_id')->orderBy('line_number');
    }

    public function childBom(): BelongsTo
    {
        return $this->belongsTo(BomHeader::class, 'child_bom_id');
    }

    public function substituteFor(): BelongsTo
    {
        return $this->belongsTo(BomLine::class, 'substitute_for_id');
    }

    public function substitutes(): HasMany
    {
        return $this->hasMany(BomLine::class, 'substitute_for_id');
    }

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class, 'part_number', 'part_number');
    }
}
