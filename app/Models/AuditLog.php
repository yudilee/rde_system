<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class AuditLog extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'audit_log';

    protected $guarded = [];

    protected $casts = [
        'change_date' => 'date',
    ];

    protected array $sortable = ['username', 'change_date', 'voucher_number'];
}
