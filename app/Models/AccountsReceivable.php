<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountsReceivable extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'accounts_receivable';

    protected $guarded = [];

    protected $casts = [
        'voucher_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_code', 'customer_code');
    }

    protected static function booted()
    {
        static::saved(function ($model) {
            app(\App\Services\LedgerPostingService::class)->postARInvoice($model);
        });

        static::deleted(function ($model) {
            app(\App\Services\LedgerPostingService::class)->reversePosting($model->voucher_number);
        });
    }
}
