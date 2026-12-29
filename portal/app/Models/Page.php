<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'title',
        'slug',
        'content',
        'image_path',
    ];

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image_path) ?? asset('images/hero_kampus.jpg');
    }
}
