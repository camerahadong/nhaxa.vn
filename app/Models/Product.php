<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'old_price', 'image',
        'category', 'store_name', 'tag', 'tag_color', 'badge',
        'rating', 'reviews_count', 'is_featured', 'is_flash_sale',
        'discount_percent', 'status', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'float',
            'is_featured' => 'boolean',
            'is_flash_sale' => 'boolean',
        ];
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeFlashSale($query)
    {
        return $query->where('is_flash_sale', true);
    }
}
