<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'filename', 'path', 'mime_type', 'size', 'width', 'height',
        'title', 'alt', 'caption', 'description', 'thumbnails', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return ['thumbnails' => 'array', 'size' => 'integer'];
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getUrlAttribute(): string
    {
        return asset($this->path);
    }

    public function getThumbUrlAttribute(): string
    {
        return asset($this->thumbnails['thumb'] ?? $this->path);
    }

    public function getMediumUrlAttribute(): string
    {
        return asset($this->thumbnails['medium'] ?? $this->path);
    }

    public function getHumanSizeAttribute(): string
    {
        if ($this->size < 1024) return $this->size . ' B';
        if ($this->size < 1048576) return round($this->size / 1024, 1) . ' KB';
        return round($this->size / 1048576, 1) . ' MB';
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    public function scopeOfType($query, string $type)
    {
        return match ($type) {
            'image' => $query->where('mime_type', 'like', 'image/%'),
            'video' => $query->where('mime_type', 'like', 'video/%'),
            'document' => $query->whereNotIn('mime_type', fn($q) => $q->where('mime_type', 'like', 'image/%')->orWhere('mime_type', 'like', 'video/%')),
            default => $query,
        };
    }
}
