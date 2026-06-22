<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockDifference extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'stock_differences';

    protected $guarded = [];

    protected $casts = [
        'stock_date' => 'date',
    ];
}
