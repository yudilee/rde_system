<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class ScheduleEmployee extends Model
{
    use HasFactory, Sortable;

    protected $table = 'schedule_employees';

    protected $guarded = [];

    protected array $sortable = ['sequence_code', 'sequence_number', 'employee_code'];
}
