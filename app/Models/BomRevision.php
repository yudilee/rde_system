<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BomRevision extends Model
{
    protected $table = 'bom_revisions';

    public $timestamps = false;

    protected $fillable = [
        'bom_id',
        'revision_number',
        'changed_by',
        'change_summary',
        'changes_json',
        'created_at',
    ];

    protected $casts = [
        'changes_json' => 'array',
        'created_at'   => 'datetime',
    ];

    public function bomHeader(): BelongsTo
    {
        return $this->belongsTo(BomHeader::class, 'bom_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
