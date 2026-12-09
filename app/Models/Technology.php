<?php

namespace App\Models;

use App\Models\Concerns\Displayable;
use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    use Displayable;

    protected $fillable = [
        'name',
        'icon',
        'sort_order',
        'is_visible',
    ];

    protected $hidden = ['created_at', 'updated_at', 'sort_order', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean'];
}
