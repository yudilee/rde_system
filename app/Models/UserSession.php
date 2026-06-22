<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class UserSession extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $table = 'user_sessions';

    protected $guarded = [];

    protected $casts = [
        'work_date' => 'date',
    ];

    protected array $sortable = ['username', 'work_date', 'start_time', 'stop_time'];
}
