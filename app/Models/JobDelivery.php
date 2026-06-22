<?php

namespace App\Models;

use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobDelivery extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'job_deliveries';

    protected $guarded = [];

    protected array $sortable = ['delivery_number', 'delivery_date', 'job_number', 'invoice_number'];

    protected $casts = [
        'delivery_date' => 'date',
        'acc_date' => 'date',
    ];

    public function jobOrder()
    {
        return $this->belongsTo(JobOrder::class, 'job_number', 'job_number');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_number', 'contract_number');
    }

    // Accessors & Mutators to map legacy DB columns to modern UI attributes
    public function getDeliveryNumberAttribute() { return $this->attributes['delivery_code'] ?? null; }
    public function setDeliveryNumberAttribute($value) { $this->attributes['delivery_code'] = $value; }

    public function getAccountingDateAttribute() { return $this->attributes['acc_date'] ?? null; }
    public function setAccountingDateAttribute($value) { $this->attributes['acc_date'] = $value; }

    public function getInvoiceNumberAttribute() { return $this->attributes['invoice_code'] ?? null; }
    public function setInvoiceNumberAttribute($value) { $this->attributes['invoice_code'] = $value; }

    public function getChassisNumberAttribute() { return $this->attributes['chassis'] ?? null; }
    public function setChassisNumberAttribute($value) { $this->attributes['chassis'] = $value; }

    public function getEngineNumberAttribute() { return $this->attributes['engineer'] ?? null; }
    public function setEngineNumberAttribute($value) { $this->attributes['engineer'] = $value; }

    public function getProductNumberAttribute() { return $this->attributes['product'] ?? null; }
    public function setProductNumberAttribute($value) { $this->attributes['product'] = $value; }

    public function getVehicleTypeAttribute() { return $this->attributes['voucher_type'] ?? null; }
    public function setVehicleTypeAttribute($value) { $this->attributes['voucher_type'] = $value; }
}
