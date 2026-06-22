<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentTransition extends Model
{
    protected $guarded = [];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function transitionedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transitioned_by');
    }

    public function document(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo('document');
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->created_at?->format('d M Y H:i') ?? '-';
    }
}
