<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class TimeIn extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'time_in';

    protected $guarded = [];

    protected $casts = [
        'work_date' => 'date',
    ];

    protected array $sortable = ['job_number', 'work_date', 'work_hours'];
}
