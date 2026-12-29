<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'type',
        'category',
        'title',
        'slug',
        'excerpt',
        'content',
        'image_path',
        'caption',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function getDateAttribute(): ?string
    {
        return $this->published_at?->locale('id')->translatedFormat('d M Y');
    }

    public function getAuthorAttribute(): string
    {
        return $this->user?->name ?? 'Tim Redaksi Portal UPN';
    }

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image_path) ?? asset('images/hero_kampus.jpg');
    }

    public function getCaptionOrExcerptAttribute(): ?string
    {
        return $this->caption ?: $this->excerpt;
    }
}
