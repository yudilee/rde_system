<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class TimeHindrance extends Model
{
    use HasFactory, Sortable;

    protected $table = 'time_hindrances';

    protected $guarded = [];

    protected array $sortable = ['job_number', 'hindrance_code', 'work_date', 'work_hours'];

    protected $casts = [
        'work_date' => 'date',
        'start_time' => 'datetime:H:i',
        'stop_time' => 'datetime:H:i',
    ];
}
