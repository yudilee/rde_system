<?php

namespace App\Models;

use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobDescriptionCode extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'job_description_codes';

    protected $guarded = [];

    protected array $sortable = ['code', 'description', 'position', 'length'];
}
