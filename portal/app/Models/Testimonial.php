<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'role',
        'content',
        'avatar_path',
    ];

    public function getQuoteAttribute(): string
    {
        $content = trim($this->content ?? '');

        return str_starts_with($content, '"') ? $content : '"'.$content.'"';
    }

    public function getInitialsAttribute(): string
    {
        return collect(preg_split('/\s+/', trim($this->name ?? '')))
            ->filter()
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->take(2)
            ->implode('');
    }

    public function getToneAttribute(): string
    {
        return ($this->id ?? 0) % 2 === 1 ? 'primary' : 'gold';
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return Media::url($this->avatar_path);
    }
}
