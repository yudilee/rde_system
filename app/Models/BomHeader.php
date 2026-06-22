<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BomHeader extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bom_headers';

    protected $fillable = [
        'bom_code',
        'bom_name',
        'bom_type',
        'job_code',
        'vehicle_type',
        'body_variant',
        'revision',
        'status',
        'effective_from',
        'effective_to',
        'routing_id',
        'notes',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to'   => 'date',
        'approved_at'   => 'datetime',
    ];

    public function bomLines(): HasMany
    {
        return $this->hasMany(BomLine::class, 'bom_id')->orderBy('line_number');
    }

    public function routing(): BelongsTo
    {
        return $this->belongsTo(Routing::class, 'routing_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function jobDescription(): BelongsTo
    {
        return $this->belongsTo(JobDescription::class, 'job_code', 'job_code');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(BomRevision::class, 'bom_id');
    }
}
