<?php

namespace App\Models;

use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'degree',
        'faculty',
        'accreditation',
        'icon',
        'description',
        'profile',
        'image_path',
    ];

    public function teachingMaterials(): HasMany
    {
        return $this->hasMany(TeachingMaterial::class);
    }

    public function getFacultyAttribute(?string $value): string
    {
        return $value ?: 'Fakultas Ilmu Pendidikan';
    }

    public function getAccreditationAttribute(?string $value): string
    {
        return $value ?: 'Akreditasi Baik Sekali';
    }

    public function getIconAttribute(?string $value): string
    {
        return $value ?: 'menu_book';
    }

    public function getProfileAttribute(?string $value): ?string
    {
        return $value ?: $this->description;
    }
}
