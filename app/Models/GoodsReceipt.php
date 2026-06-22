<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoodsReceipt extends Model
{
    protected $table = 'goods_receipts';

    protected $fillable = [
        'gr_number',
        'gr_date',
        'po_number',
        'vendor_code',
        'received_by',
        'posted_by',
        'status',
        'notes',
    ];

    protected $casts = [
        'gr_date' => 'date',
    ];

    public function lines(): HasMany
    {
        return $this->hasMany(GoodsReceiptLine::class, 'gr_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_code', 'vendor_code');
    }
}
