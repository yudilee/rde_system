<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class GeneralEntry extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'general_entries';

    protected $guarded = [];

    protected $casts = [
        'entry_date' => 'date',
        'cancel_date' => 'date',
    ];

    protected array $sortable = ['entry_date', 'account1', 'amount', 'giro_number'];
}
