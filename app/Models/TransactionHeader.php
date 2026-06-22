<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionHeader extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transaction_headers';

    protected $guarded = [];

    protected $casts = [
        'voucher_date' => 'date',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class, 'voucher_number', 'voucher_number');
    }

    public function purchaseOrderHeader()
    {
        return $this->belongsTo(PurchaseOrderHeader::class, 'voucher_number', 'voucher_number');
    }

    public function accountsPayable()
    {
        return $this->hasMany(AccountsPayable::class, 'voucher_number', 'voucher_number');
    }

    public function accountsReceivable()
    {
        return $this->hasMany(AccountsReceivable::class, 'voucher_number', 'voucher_number');
    }

    public function taxIn()
    {
        return $this->hasMany(TaxIn::class, 'voucher_number', 'voucher_number');
    }

    public function taxOut()
    {
        return $this->hasMany(TaxOut::class, 'voucher_number', 'voucher_number');
    }
}
