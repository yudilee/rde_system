<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;

class ContractJob extends Model
{
    use HasFactory, SoftDeletes, Sortable;

    protected $table = 'contract_jobs';

    protected $guarded = [];

    protected array $sortable = ['contract_number', 'job_description_code', 'units', 'unit_price'];

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_number', 'contract_number');
    }
}
