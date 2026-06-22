<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class JobDetail extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'job_details';

    protected $guarded = [];

    protected array $sortable = ['job_number', 'job_type', 'job_unit', 'total_cost', 'status'];

    protected $casts = [
        'receive_date' => 'date',
        'finish_date' => 'date',
        'delivery_date' => 'date',
        'acc_date' => 'date',
        'actual_date' => 'date',
        'last_operation_date' => 'date',
    ];

    public function job()
    {
        return $this->belongsTo(JobOrder::class, 'job_number', 'job_number');
    }
}
