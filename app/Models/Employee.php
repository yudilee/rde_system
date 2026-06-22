<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class Employee extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'employees';

    protected $guarded = [];

    protected array $sortable = ['employee_code', 'name', 'job_title'];
}
