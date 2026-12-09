<?php

namespace App\Models;

use App\Models\Concerns\Displayable;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use Displayable;

    protected $fillable = [
        'name',
        'level',
        'icon',
        'sort_order',
        'is_visible',
    ];

    protected $hidden = ['created_at', 'updated_at', 'sort_order', 'is_visible'];

    protected $casts = ['level' => 'integer', 'is_visible' => 'boolean'];
}
