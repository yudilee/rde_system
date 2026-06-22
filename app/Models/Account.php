<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class Account extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'accounts';

    protected $guarded = [];

    protected array $sortable = ['account_code', 'description', 'transaction_code'];
}
