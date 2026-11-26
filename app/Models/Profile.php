<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'headline',
        'hero_badge',
        'bio',
        'avatar_path',
        'skills',
        'email',
        'phone',
        'location',
        'github_url',
        'linkedin_url',
        'instagram_url',
        'resume_url',
    ];

    public function getSkillsArrayAttribute(): array
    {
        if (empty($this->skills)) {
            return [];
        }
        return array_map('trim', explode(',', $this->skills));
    }
}
