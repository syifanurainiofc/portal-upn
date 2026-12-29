<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Media;
use App\Support\SlugGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class AdminController extends Controller
{
    use AuthorizesRequests;

    /**
     * Resolve a unique slug from the submitted slug or a fallback title/name.
     *
     * @param  array<string, mixed>  $validated
     */
    protected function uniqueSlug(Model $model, array $validated, string $fallback, ?int $ignoreId = null): string
    {
        $source = filled($validated['slug'] ?? null) ? (string) $validated['slug'] : $fallback;

        return SlugGenerator::generate($model, $source, $ignoreId);
    }

    protected function deleteMedia(?string $path): void
    {
        Media::delete($path);
    }
}
