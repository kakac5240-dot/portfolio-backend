<?php

namespace App\Models;

use App\Models\Concerns\Displayable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasMediaUrls;

class Testimonial extends Model
{
    use Displayable, HasMediaUrls;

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
        return $this->mediaUrl($this->photo);
    }
}
