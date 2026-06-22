<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class MaterialGroup extends Model
{
    use HasFactory, Sortable;

    protected $table = 'material_groups';

    protected $guarded = [];

    protected array $sortable = ['part_number', 'group_name'];
}
