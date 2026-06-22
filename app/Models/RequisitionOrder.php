<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class RequisitionOrder extends Model
{
    use HasFactory, Sortable;

    protected $table = 'requisition_orders';

    protected $guarded = [];

    protected array $sortable = ['requisition_number', 'purchase_order_number', 'part_number', 'quantity_ordered'];
}
