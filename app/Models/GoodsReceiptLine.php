<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoodsReceiptLine extends Model
{
    protected $table = 'goods_receipt_lines';

    protected $fillable = [
        'gr_id',
        'po_line_id',
        'part_number',
        'quantity_ordered',
        'quantity_received',
        'unit_cost',
        'notes',
        'uom',
        'conversion_factor',
        'stock_qty_ordered',
        'stock_qty_received',
    ];

    protected $casts = [
        'quantity_ordered'  => 'decimal:4',
        'quantity_received' => 'decimal:4',
        'unit_cost'         => 'decimal:2',
        'conversion_factor' => 'decimal:4',
        'stock_qty_ordered' => 'decimal:4',
        'stock_qty_received' => 'decimal:4',
    ];

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(GoodsReceipt::class, 'gr_id');
    }

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class, 'part_number', 'part_number');
    }
}
