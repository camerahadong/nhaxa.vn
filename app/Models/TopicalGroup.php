<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TopicalGroup extends Model
{
    protected $fillable = [
        'keyword', 'slug', 'title', 'description', 'brand', 'sort_order',
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($group) {
            if (empty($group->slug)) {
                $group->slug = Str::slug($group->keyword);
            }
        });
    }

    public function pillarArticle()
    {
        return $this->hasOne(Post::class, 'focus_keyword', 'keyword')
            ->where('role', 'pillar');
    }

    public function supportingArticles()
    {
        return $this->hasMany(Post::class, 'pillar_keyword', 'keyword')
            ->where('role', 'supporting');
    }

    public function allArticles()
    {
        return $this->hasMany(Post::class, 'pillar_keyword', 'keyword');
    }
}
