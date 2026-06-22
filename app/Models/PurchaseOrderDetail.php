<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrderDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'purchase_order_details';

    protected $guarded = [];

    protected $casts = [
        'voucher_date' => 'date',
        'conversion_factor' => 'decimal:4',
        'stock_qty' => 'decimal:4',
        'stock_qty_received' => 'decimal:4',
    ];

    public function header()
    {
        return $this->belongsTo(PurchaseOrderHeader::class, 'voucher_number', 'voucher_number');
    }
}
