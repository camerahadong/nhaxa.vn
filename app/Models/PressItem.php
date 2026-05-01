<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PressItem extends Model
{
    protected $fillable = [
        'source', 'logo', 'url', 'title', 'description',
        'group', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeMain($query)
    {
        return $query->where('group', 'main');
    }

    public function scopeOther($query)
    {
        return $query->where('group', 'other');
    }
}
