<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class MaterialList extends Model
{
    use HasFactory, Sortable;

    protected $table = 'material_lists';

    protected $guarded = [];

    protected array $sortable = ['job_number', 'part_number', 'quantity', 'voucher_number', 'voucher_date'];

    protected $casts = [
        'voucher_date' => 'date',
    ];
}
