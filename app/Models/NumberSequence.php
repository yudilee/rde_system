<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NumberSequence extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'number_sequences';

    protected $guarded = [];

    protected $casts = [
        'last_date' => 'date',
    ];
}
