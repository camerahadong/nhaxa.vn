<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Store extends Model
{
    protected $fillable = [
        'name', 'slug', 'since_year', 'generation', 'specialty',
        'color', 'badges', 'products_count', 'reviews_count',
        'rating', 'image', 'description', 'status', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'badges' => 'array',
            'rating' => 'float',
        ];
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($store) {
            if (empty($store->slug)) {
                $store->slug = Str::slug($store->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getYearsExperienceAttribute()
    {
        return $this->since_year ? date('Y') - $this->since_year : null;
    }
}
