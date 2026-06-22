<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class DownPayment extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'down_payments';

    protected $guarded = [];

    protected $casts = [
        'payment_date' => 'date',
    ];

    protected array $sortable = ['payment_code', 'payment_date', 'amount', 'contract_number'];
}
