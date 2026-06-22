<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class StockTake extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'stock_takes';

    protected $guarded = [];

    protected $casts = [
        'stock_date' => 'date',
        'current_date' => 'date',
        'adjust_date' => 'date',
    ];

    protected array $sortable = ['part_number', 'system_qty', 'physical_qty', 'stock_date'];
}
