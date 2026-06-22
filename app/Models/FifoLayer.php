<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FifoLayer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fifo_layers';

    protected $guarded = [];

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_number', 'part_number');
    }
}
