<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;

class TransactionReport extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'transaction_reports';

    protected $guarded = [];

    protected $casts = [
        'voucher_date' => 'date',
    ];

    protected array $sortable = ['voucher_number', 'voucher_date', 'vendor_code', 'total_amount', 'status'];
}
