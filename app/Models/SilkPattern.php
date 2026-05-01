<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SilkPattern extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'image',
        'origin', 'technique', 'material', 'category',
        'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($pattern) {
            if (empty($pattern->slug)) {
                $pattern->slug = Str::slug($pattern->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
