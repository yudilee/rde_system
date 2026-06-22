<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Constant extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'constants';

    protected $guarded = [];

    protected $casts = [
        'date_value' => 'date',
    ];
}
