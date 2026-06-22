<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class ProformaMaterial extends Model
{
    use HasFactory, Sortable;

    protected $table = 'proforma_materials';

    protected $guarded = [];

    protected array $sortable = ['proforma_number', 'part_number', 'quantity'];
}
