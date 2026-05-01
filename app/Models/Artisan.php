<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Artisan extends Model
{
    protected $fillable = [
        'name', 'slug', 'role', 'experience', 'quote', 'bio',
        'image', 'video_url', 'tags', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'tags' => 'array',
        ];
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($artisan) {
            if (empty($artisan->slug)) {
                $artisan->slug = Str::slug($artisan->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
