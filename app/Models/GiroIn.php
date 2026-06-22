<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class GiroIn extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'giro_in';

    protected $guarded = [];

    protected array $sortable = ['bank_note', 'giro_number', 'entry_date', 'amount', 'clear_date'];

    protected $casts = [
        'entry_date' => 'date',
        'due_date' => 'date',
        'due_date2' => 'date',
        'clear_date' => 'date',
        'cancel_date' => 'date',
    ];
}
