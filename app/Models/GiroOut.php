<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class GiroOut extends Model
{
    use HasFactory, Sortable;

    protected $table = 'giro_out';

    protected $guarded = [];

    protected array $sortable = ['buku_code', 'nomor_urut', 'entry_date', 'amount'];

    protected $casts = [
        'entry_date' => 'date',
        'cancel_date' => 'date',
    ];
}
