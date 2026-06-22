<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockReservation extends Model
{
    use HasFactory;

    protected $table = 'stock_reservations';

    protected $fillable = [
        'part_number',
        'job_number',
        'job_unit',
        'quantity_reserved',
        'quantity_issued',
        'status',
        'reserved_at',
        'expires_at',
    ];

    protected $casts = [
        'quantity_reserved' => 'decimal:4',
        'quantity_issued'   => 'decimal:4',
        'reserved_at'       => 'datetime',
        'expires_at'        => 'datetime',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class, 'part_number', 'part_number');
    }

    public function jobOrder(): BelongsTo
    {
        return $this->belongsTo(JobOrder::class, 'job_number', 'job_number');
    }
}
