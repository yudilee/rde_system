<?php

namespace App\Models;

use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TimeRecord extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'time_records';

    protected $guarded = [];

    protected array $sortable = ['employee_code', 'job_number', 'operation_code', 'work_date', 'work_hours'];

    protected $casts = [
        'work_date'    => 'date',
        'work_hours'   => 'decimal:2',
        'rate_at_time' => 'decimal:2',
        'labor_cost'   => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
