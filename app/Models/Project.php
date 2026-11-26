<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'description',
        'cover_image',
        'technologies',
        'demo_url',
        'github_url',
        'is_featured',
        'order_index',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function images()
    {
        return $this->hasMany(ProjectImage::class);
    }

    public function getTechArrayAttribute(): array
    {
        if (empty($this->technologies)) {
            return [];
        }
        return array_map('trim', explode(',', $this->technologies));
    }
}
