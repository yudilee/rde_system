<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class Part extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'parts';

    protected $guarded = [];

    protected $casts = [
        'created_date' => 'date',
        'price1_date' => 'date',
        'price2_date' => 'date',
        'price3_date' => 'date',
        'last_receipt_date' => 'date',
        'last_sale_date' => 'date',
        'last_order_date' => 'date',
    ];

    protected array $sortable = ['part_number', 'description', 'stock_qty', 'avg_cost', 'last_cost', 'sales_price', 'location'];

    public function fifoLayers()
    {
        return $this->hasMany(FifoLayer::class, 'part_number', 'part_number');
    }

    public function averageCost()
    {
        return $this->hasOne(AverageCost::class, 'part_number', 'part_number');
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, 'part_number', 'part_number');
    }

    public function purchaseOrderDetails()
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'part_number', 'part_number');
    }

    public function purchaseRequisitions()
    {
        return $this->hasMany(PurchaseRequisition::class, 'part_number', 'part_number');
    }

    public function stockTakes()
    {
        return $this->hasMany(StockTake::class, 'part_number', 'part_number');
    }

    public function jobMaterials()
    {
        return $this->hasMany(JobMaterial::class, 'part_number', 'part_number');
    }

    public function materialRequirements()
    {
        return $this->hasMany(MaterialRequirement::class, 'part_number', 'part_number');
    }

    public function uomConversions()
    {
        return $this->hasMany(PartUomConversion::class, 'part_number', 'part_number');
    }
}
