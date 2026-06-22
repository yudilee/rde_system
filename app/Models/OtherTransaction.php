<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class OtherTransaction extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'other_transactions';

    protected $guarded = [];

    protected $casts = [
        'voucher_date' => 'date',
        'payment_date' => 'date',
    ];

    protected array $sortable = ['type', 'voucher_number', 'voucher_date', 'amount'];
}
