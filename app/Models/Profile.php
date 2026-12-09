<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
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
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function getCvUrlAttribute(): ?string
    {
        return $this->cv_path ? Storage::disk('public')->url($this->cv_path) : null;
    }
}
