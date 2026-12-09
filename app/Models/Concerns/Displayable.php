<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Pour les éléments affichés sur le site : seulement les éléments
 * visibles, dans l'ordre choisi depuis l'admin.
 */
trait Displayable
{
    public function scopeDisplayed(Builder $query): Builder
    {
        return $query->where('is_visible', true)->orderBy('sort_order');
    }
}
