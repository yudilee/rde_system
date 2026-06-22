<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class Proforma extends Model
{
    use HasFactory, Sortable;

    protected $table = 'proformas';

    protected $guarded = [];

    protected array $sortable = ['proforma_number', 'grand_total', 'status', 'job_number'];
}
