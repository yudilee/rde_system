<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoutingOperation extends Model
{
    use HasFactory;

    protected $table = 'routing_operations';

    protected $fillable = [
        'routing_id',
        'sequence_no',
        'stage_code',
        'operation_name',
        'planned_hours',
        'department',
    ];

    protected $casts = [
        'planned_hours' => 'decimal:2',
    ];

    public function routing(): BelongsTo
    {
        return $this->belongsTo(Routing::class, 'routing_id');
    }
}
