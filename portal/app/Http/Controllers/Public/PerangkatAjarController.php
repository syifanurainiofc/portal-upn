<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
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

    public function download(string $slug): StreamedResponse
    {
        $material = TeachingMaterial::query()->published()->where('slug', $slug)->firstOrFail();

        abort_unless($material->file_path, 404);

        $material->increment('download_count');

        return Media::download(
            $material->file_path,
            $material->slug.'.'.strtolower($material->file_type ?: 'pdf')
        );
    }
}
