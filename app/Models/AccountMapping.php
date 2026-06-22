<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class AccountMapping extends Model
{
    use HasFactory, Sortable;

    protected $table = 'account_mappings';

    protected $guarded = [];

    protected array $sortable = ['transaction_type', 'account_code', 'description'];
}
