<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class JobProfile extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'job_profiles';

    protected $guarded = [];

    protected array $sortable = ['profile_code', 'unit_price', 'units', 'total_cost'];
}
