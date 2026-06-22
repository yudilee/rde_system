<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class MaterialRequirement extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'material_requirements';

    protected $guarded = [];

    protected array $sortable = ['requisition_number', 'part_number', 'quantity', 'job_number', 'requisition_date', 'status'];

    protected $casts = [
        'requisition_date' => 'date',
        'conversion_factor' => 'decimal:4',
        'stock_qty' => 'decimal:4',
    ];
}
