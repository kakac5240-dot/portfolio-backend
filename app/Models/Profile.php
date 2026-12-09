<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasMediaUrls;

class Profile extends Model
{
    use HasMediaUrls;

    protected $fillable = [
        'first_name',
        'full_name',
        'job_title',
        'headline',
        'intro',
        'photo',
        'cv_path',
        'about_title',
        'about_text',
        'email',
        'phone',
        'cta_title',
        'cta_text',
    ];

    protected $hidden = ['created_at', 'updated_at'];

    protected $appends = ['photo_url', 'cv_url'];

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->mediaUrl($this->photo);
    }

    public function getCvUrlAttribute(): ?string
    {
        return $this->mediaUrl($this->cv_path);
    }
}
