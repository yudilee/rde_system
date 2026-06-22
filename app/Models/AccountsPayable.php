<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountsPayable extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'accounts_payable';

    protected $guarded = [];

    protected $casts = [
        'voucher_date' => 'date',
        'last_paid_date' => 'date',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_code', 'vendor_code');
    }

    protected static function booted()
    {
        static::saved(function ($model) {
            app(\App\Services\LedgerPostingService::class)->postAPInvoice($model);
        });

        static::deleted(function ($model) {
            app(\App\Services\LedgerPostingService::class)->reversePosting($model->voucher_number);
        });
    }
}
