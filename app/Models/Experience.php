<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'position',
        'company',
        'location',
        'type',
        'start_date',
        'end_date',
        'is_current',
        'description',
        'photo_path',
        'documentation_photos',
        'order_index',
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'documentation_photos' => 'array',
    ];

    /**
     * Return all proof photos (combines photo_path and documentation_photos array)
     */
    public function getAllPhotosAttribute(): array
    {
        $photos = is_array($this->documentation_photos) ? $this->documentation_photos : [];
        if (!empty($this->photo_path) && !in_array($this->photo_path, $photos)) {
            array_unshift($photos, $this->photo_path);
        }
        return array_values(array_filter($photos));
    }
}
