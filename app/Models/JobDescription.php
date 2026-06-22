<?php

namespace App\Models;

use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobDescription extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'job_descriptions';

    protected $guarded = [];

    protected array $sortable = ['code', 'description', 'unit_price'];

    public function jobOperations()
    {
        return $this->hasMany(JobOperation::class, 'job_description_id', 'id');
    }

    public function jobMaterials()
    {
        return $this->hasMany(JobMaterial::class, 'job_description_id', 'id');
    }
}
