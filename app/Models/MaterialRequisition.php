<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class MaterialRequisition extends Model
{
    use HasFactory, Sortable;

    protected $table = 'material_requisitions';

    protected $guarded = [];

    protected array $sortable = ['requisition_number', 'part_number', 'quantity', 'job_number', 'requisition_date', 'status'];

    protected $casts = [
        'requisition_date' => 'date',
    ];
}
