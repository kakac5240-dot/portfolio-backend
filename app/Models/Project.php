<?php

namespace App\Models;

use App\Models\Concerns\Displayable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    use Displayable;

    protected $fillable = [
        'title',
        'description',
        'image',
        'demo_url',
        'code_url',
        'sort_order',
        'is_visible',
    ];

    protected $hidden = ['created_at', 'updated_at', 'sort_order', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean'];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }
}
