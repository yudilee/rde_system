<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class Group extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'groups';

    protected $guarded = [];

    protected array $sortable = ['group_name', 'part_number'];

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_number', 'part_number');
    }
}
