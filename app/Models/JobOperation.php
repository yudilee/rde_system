<?php

namespace App\Models;

use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOperation extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'job_operations';

    protected $guarded = [];

    protected array $sortable = ['job_description_code', 'sequence_number', 'operation_code', 'work_hours'];
}
