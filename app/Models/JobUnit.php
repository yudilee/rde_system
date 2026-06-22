<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class JobUnit extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'job_units';

    protected $guarded = [];

    protected array $sortable = ['job_number', 'unit_number', 'status', 'operation_code', 'last_operation_date', 'finish_date'];

    protected $casts = [
        'last_operation_date' => 'date',
        'finish_date' => 'date',
        'actual_delivery_date' => 'date',
    ];

    public function timeline()
    {
        return $this->morphMany(TimelineEntry::class, 'timelineable');
    }

    public function jobOrder()
    {
        return $this->belongsTo(JobOrder::class, 'job_number', 'job_number');
    }

    public function stage()
    {
        return $this->belongsTo(ProductionStage::class, 'stage_id');
    }
}
