<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Generate a unique slug for any Eloquent model with a slug column.
     */
    public static function generate(Model $model, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'konten';
        $slug = $base;
        $suffix = 2;

        while (self::exists($model, $slug, $ignoreId)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private static function exists(Model $model, string $slug, ?int $ignoreId): bool
    {
        return $model->newQuery()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
