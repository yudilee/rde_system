<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class TransactionDetail extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'transaction_details';

    protected $guarded = [];

    protected $casts = [
        'voucher_date' => 'date',
        'conversion_factor' => 'decimal:4',
        'stock_qty' => 'decimal:4',
    ];

    protected array $sortable = ['voucher_number', 'voucher_date', 'transaction_type2', 'part_number', 'quantity'];

    public function header()
    {
        return $this->belongsTo(TransactionHeader::class, 'voucher_no', 'voucher_no');
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_number', 'part_number');
    }
}
