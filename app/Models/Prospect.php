<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class Prospect extends Model
{
    use HasFactory, Sortable;

    protected $table = 'prospects';

    protected $guarded = [];

    protected array $sortable = ['customer_code', 'name1', 'phone', 'city1', 'sales_code'];

    protected $casts = [
        'last_visit_date' => 'date',
        'registration_date' => 'date',
    ];
}
