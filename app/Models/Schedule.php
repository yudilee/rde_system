<?php

namespace App\Models;

use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'schedules';

    protected $guarded = [];

    protected array $sortable = ['job_number', 'operation_code', 'work_date', 'work_hours', 'status'];

    protected $casts = [
        'work_date' => 'date',
    ];
}
