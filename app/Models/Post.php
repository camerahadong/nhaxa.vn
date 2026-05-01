<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'image',
        'meta_title',
        'meta_description',
        'focus_keyword',
        'role',
        'pillar_keyword',
        'brand',
        'author',
        'category',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->content));
        return max(1, ceil($wordCount / 200));
    }

    public function scopePillar($query)
    {
        return $query->where('role', 'pillar');
    }

    public function scopeSupporting($query)
    {
        return $query->where('role', 'supporting');
    }

    public function supportingArticles()
    {
        return $this->hasMany(Post::class, 'pillar_keyword', 'focus_keyword')
            ->where('role', 'supporting');
    }

    public function pillarArticle()
    {
        return $this->belongsTo(Post::class, 'pillar_keyword', 'focus_keyword')
            ->where('role', 'pillar');
    }

    public function topicalGroup()
    {
        return $this->belongsTo(TopicalGroup::class, 'pillar_keyword', 'keyword');
    }
}
