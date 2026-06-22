<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class VisitHistory extends Model
{
    use HasFactory, Sortable;

    protected $table = 'visit_history';

    protected $guarded = [];

    protected array $sortable = ['customer_code', 'sales_code', 'visit_date'];

    protected $casts = [
        'visit_date' => 'date',
        'visit_time' => 'datetime:H:i',
    ];
}
