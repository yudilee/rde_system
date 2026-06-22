<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class Vendor extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'vendors';

    protected $guarded = [];

    protected array $sortable = ['vendor_code', 'name', 'city', 'phone'];

    public function periodBalances()
    {
        return $this->hasMany(VendorPeriodBalance::class, 'vendor_code', 'vendor_code');
    }

    public function accountsPayable()
    {
        return $this->hasMany(AccountsPayable::class, 'vendor_code', 'vendor_code');
    }

    public function vendorPayments()
    {
        return $this->hasMany(VendorPayment::class, 'vendor_code', 'vendor_code');
    }

    public function purchaseOrderHeaders()
    {
        return $this->hasMany(PurchaseOrderHeader::class, 'vendor_code', 'vendor_code');
    }
}
