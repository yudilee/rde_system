<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class Customer extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'customers';

    protected $guarded = [];

    protected $casts = [
        'last_visit_date' => 'date',
        'last_record_date' => 'date',
    ];

    protected array $sortable = ['customer_code', 'name1', 'city1', 'phone'];

    public function accountsReceivable()
    {
        return $this->hasMany(AccountsReceivable::class, 'customer_code', 'customer_code');
    }

    public function customerPayments()
    {
        return $this->hasMany(CustomerPayment::class, 'customer_code', 'customer_code');
    }

    public function jobs()
    {
        return $this->hasMany(JobOrder::class, 'customer_code', 'customer_code');
    }
}
