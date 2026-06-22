<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;
use App\Traits\LogsActivity;

class DatabaseDocumentation extends Model
{
    use HasFactory, SoftDeletes, Sortable, LogsActivity;

    protected $guarded = [];

    protected array $sortable = ['file_name', 'field_name', 'sequence'];
}
