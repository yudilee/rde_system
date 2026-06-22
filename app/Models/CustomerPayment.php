<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class CustomerPayment extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'customer_payments';

    protected $guarded = [];

    protected $casts = [
        'payment_date' => 'date',
    ];

    protected array $sortable = ['payment_code', 'payment_date', 'customer_code', 'amount', 'status'];

    protected static function booted()
    {
        static::saved(function ($model) {
            app(\App\Services\LedgerPostingService::class)->postPayment($model);
        });

        static::deleted(function ($model) {
            $reference = $model->payment_code ?: $model->voucher_number;
            if ($reference) {
                app(\App\Services\LedgerPostingService::class)->reversePosting($reference);
            }
        });
    }
}
