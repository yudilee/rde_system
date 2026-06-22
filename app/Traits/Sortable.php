<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Sortable
{
    public function scopeSort(Builder $query, ?string $sort, ?string $direction = 'asc'): Builder
    {
        if (!$sort || !in_array($sort, $this->sortable ?? [])) {
            return $query->orderBy('id', 'desc');
        }
        return $query->orderBy($sort, in_array($direction, ['asc', 'desc']) ? $direction : 'asc');
    }
}
