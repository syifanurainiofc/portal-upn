<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PerangkatAjarController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $level = trim((string) $request->query('jenjang', ''));
        $program = trim((string) $request->query('program_studi', ''));
        $subject = trim((string) $request->query('mata_pelajaran', ''));

        $materials = TeachingMaterial::query()
            ->published()
            ->with('studyProgram')
            ->when($query !== '', fn (Builder $q) => Search::apply($q, ['title', 'description', 'subject', 'level', 'studyProgram.name'], $query))
            ->when($level !== '', fn (Builder $q) => $q->where('level', $level))
            ->when($program !== '', fn (Builder $q) => $q->whereHas('studyProgram', fn (Builder $sp) => $sp->where('name', $program)))
            ->when($subject !== '', fn (Builder $q) => $q->where('subject', $subject))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('public.perangkat-ajar.index', [
            'materials' => $materials,
            'levels' => TeachingMaterial::query()->published()->distinct()->orderBy('level')->pluck('level')->filter()->values()->all(),
            'programs' => StudyProgram::query()->whereHas('teachingMaterials', fn ($q) => $q->published())->orderBy('name')->pluck('name')->values()->all(),
            'subjects' => TeachingMaterial::query()->published()->distinct()->orderBy('subject')->pluck('subject')->filter()->values()->all(),
            'filters' => [
                'q' => $query,
                'jenjang' => $level,
                'program_studi' => $program,
                'mata_pelajaran' => $subject,
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $material = TeachingMaterial::query()->published()->with('studyProgram')->where('slug', $slug)->firstOrFail();

        $related = TeachingMaterial::query()
            ->published()
            ->with('studyProgram')
            ->whereKeyNot($material->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.perangkat-ajar.show', [
            'material' => $material,
            'related' => $related,
        ]);
    }

    public function download(Request $request, string $slug): StreamedResponse
    {
        $material = TeachingMaterial::query()->published()->where('slug', $slug)->firstOrFail();

        abort_unless($material->file_path && Media::exists($material->file_path), 404);

        $shouldCount = $request->isMethod('GET');

        $purpose = strtolower((string) $request->headers->get('Purpose', ''));
        $secPurpose = strtolower((string) $request->headers->get('Sec-Purpose', ''));
        $xMoz = strtolower((string) $request->headers->get('X-Moz', ''));
        $xPurpose = strtolower((string) $request->headers->get('X-Purpose', ''));

        if (in_array($purpose, ['prefetch', 'preview'], true)
            || in_array($secPurpose, ['prefetch', 'preview'], true)
            || $xMoz === 'prefetch'
            || $xPurpose === 'preview') {
            $shouldCount = false;
        }

        $range = trim((string) $request->headers->get('Range', ''));
        if ($range !== '' && ! str_starts_with(strtolower($range), 'bytes=0-')) {
            $shouldCount = false;
        }

        if ($shouldCount) {
            $fingerprint = sha1(implode('|', [
                $request->ip() ?: 'unknown-ip',
                (string) $request->userAgent(),
            ]));
            $cacheKey = 'download-hit:teaching-material:'.$material->id.':'.$fingerprint;

            if (Cache::add($cacheKey, true, now()->addSeconds(3))) {
                TeachingMaterial::query()->whereKey($material->id)->increment('download_count');
            }
        }

        return Media::download(
            $material->file_path,
            $material->slug.'.'.strtolower($material->file_type ?: 'pdf')
        );
    }
}
