<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaxIn extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tax_in';

    protected $guarded = [];

    protected $casts = [
        'tax_date' => 'date',
        'report_date' => 'date',
        'voucher_date' => 'date',
    ];
}
