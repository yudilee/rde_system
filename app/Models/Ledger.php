<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;

class Ledger extends Model
{
    use HasFactory, Sortable;

    protected $table = 'ledgers';

    protected $guarded = [];

    protected array $sortable = ['account_code', 'description', 'amount', 'reference', 'flag'];
}
