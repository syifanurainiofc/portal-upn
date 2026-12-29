<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\HeroSlideFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    /** @use HasFactory<HeroSlideFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'subtitle',
        'image_path',
        'button_text',
        'button_url',
        'order',
    ];

    /**
     * @var list<string>
     */
    protected $appends = [
        'badge',
        'description',
        'side_caption',
        'primary_cta',
        'secondary_cta',
        'image_url',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    public function getBadgeAttribute(): string
    {
        return 'Sorotan UPN';
    }

    public function getDescriptionAttribute(): ?string
    {
        return $this->subtitle;
    }

    public function getSideCaptionAttribute(): ?string
    {
        return $this->subtitle;
    }

    /**
     * @return array{label: string, url: string}
     */
    public function getPrimaryCtaAttribute(): array
    {
        $url = trim((string) $this->button_url);
        $isSafe = $url !== ''
            && ((str_starts_with($url, '/') && ! str_starts_with($url, '//')) || str_starts_with($url, 'https://') || str_starts_with($url, 'http://'));

        return [
            'label' => $this->button_text ?: 'Jelajahi Program Studi',
            'url' => url($isSafe ? $url : '/program-studi'),
        ];
    }

    /**
     * @return array{label: string, url: string}
     */
    public function getSecondaryCtaAttribute(): array
    {
        return [
            'label' => 'Akses Perangkat Ajar',
            'url' => url('/perangkat-ajar'),
        ];
    }

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image_path) ?? '';
    }
}
