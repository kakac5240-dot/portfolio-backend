<?php

namespace App\Models;

use App\Models\Concerns\Displayable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Testimonial extends Model
{
    use Displayable;

    protected $fillable = [
        'author_name',
        'author_role',
        'message',
        'photo',
        'sort_order',
        'is_visible',
    ];

    protected $hidden = ['created_at', 'updated_at', 'sort_order', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean'];

    protected $appends = ['photo_url'];

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }
}
