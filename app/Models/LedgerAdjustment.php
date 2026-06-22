<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;

class LedgerAdjustment extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $guarded = [];

    protected array $sortable = ['account_code', 'adjustment_date', 'description', 'amount'];

    protected $casts = [
        'date' => 'date',
    ];
}
