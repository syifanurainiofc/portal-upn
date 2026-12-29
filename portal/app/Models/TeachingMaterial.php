<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\TeachingMaterialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingMaterial extends Model
{
    /** @use HasFactory<TeachingMaterialFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'study_program_id',
        'title',
        'slug',
        'level',
        'subject',
        'description',
        'file_path',
        'file_type',
        'download_count',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'download_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getProgramStudiAttribute(): ?string
    {
        return $this->studyProgram?->name;
    }

    public function getFileSizeAttribute(): string
    {
        return Media::formattedSize($this->file_path) ?? '—';
    }

    public function getFileUrlAttribute(): ?string
    {
        return Media::url($this->file_path);
    }

    public function getFileTypeLabelAttribute(): string
    {
        return strtoupper($this->file_type ?: 'PDF');
    }
}
