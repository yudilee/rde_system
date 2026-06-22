<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class ScheduleTemplate extends Model
{
    use HasFactory, Sortable;

    protected $table = 'schedule_templates';

    protected $guarded = [];

    protected array $sortable = ['job_number', 'operation_code', 'work_date', 'work_hours', 'status'];

    protected $casts = [
        'work_date' => 'date',
        'start_time' => 'datetime:H:i',
        'stop_time' => 'datetime:H:i',
    ];
}
