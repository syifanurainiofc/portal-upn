<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
    ];

    public function getImageUrlAttribute(): string
    {
        return Media::url($this->image_path) ?? asset('images/hero_kampus.jpg');
    }

    public function getDetailAttribute(): ?string
    {
        return $this->description;
    }
}
