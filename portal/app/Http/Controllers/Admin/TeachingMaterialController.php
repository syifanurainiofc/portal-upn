<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\TeachingMaterialRequest;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeachingMaterialController extends AdminController
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', TeachingMaterial::class);

        $query = trim((string) $request->query('q', ''));
        $studyProgramId = $request->query('program_studi', '');
        $level = trim((string) $request->query('jenjang', ''));
        $published = $request->query('publikasi', '');

        $materials = TeachingMaterial::query()
            ->with('studyProgram')
            ->when($query !== '', fn ($q) => Search::apply($q, ['title', 'subject', 'level', 'description', 'studyProgram.name'], $query))
            ->when($studyProgramId !== '', fn ($q) => $q->where('study_program_id', $studyProgramId))
            ->when($level !== '', fn ($q) => $q->where('level', $level))
            ->when($published === '1', fn ($q) => $q->published())
            ->when($published === '0', fn ($q) => $q->where('is_published', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.teaching-materials.index', [
            'materials' => $materials,
            'query' => $query,
            'studyProgramId' => $studyProgramId,
            'level' => $level,
            'published' => $published,
            'programs' => StudyProgram::query()->orderBy('name')->get(['id', 'name']),
            'levels' => config('portal.levels'),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', TeachingMaterial::class);

        return view('admin.teaching-materials.form', [
            'material' => null,
            'programs' => StudyProgram::query()->orderBy('name')->get(['id', 'name']),
            'levels' => config('portal.levels'),
            'fileTypes' => config('portal.file_types'),
        ]);
    }

    public function store(TeachingMaterialRequest $request): RedirectResponse
    {
        $this->authorize('create', TeachingMaterial::class);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug(new TeachingMaterial(), $data, $data['title']);
        $data['user_id'] = $request->user()->id;
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        if ($request->hasFile('file')) {
            $data['file_path'] = Media::upload($request->file('file'), 'materials');
            $data['file_type'] = strtoupper($request->file('file')->getClientOriginalExtension());
        }

        unset($data['file']);

        TeachingMaterial::query()->create($data);

        return redirect()->route('admin.teaching-materials.index')->with('status', 'Perangkat ajar berhasil disimpan.');
    }

    public function edit(TeachingMaterial $teachingMaterial): View
    {
        $this->authorize('update', $teachingMaterial);

        return view('admin.teaching-materials.form', [
            'material' => $teachingMaterial,
            'programs' => StudyProgram::query()->orderBy('name')->get(['id', 'name']),
            'levels' => config('portal.levels'),
            'fileTypes' => config('portal.file_types'),
        ]);
    }

    public function update(TeachingMaterialRequest $request, TeachingMaterial $teachingMaterial): RedirectResponse
    {
        $this->authorize('update', $teachingMaterial);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($teachingMaterial, $data, $data['title'], $teachingMaterial->id);
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        if ($request->hasFile('file')) {
            $this->deleteMedia($teachingMaterial->file_path);
            $data['file_path'] = Media::upload($request->file('file'), 'materials');
            $data['file_type'] = strtoupper($request->file('file')->getClientOriginalExtension());
        }

        unset($data['file']);

        $teachingMaterial->update($data);

        return redirect()->route('admin.teaching-materials.index')->with('status', 'Perangkat ajar berhasil diperbarui.');
    }

    public function destroy(TeachingMaterial $teachingMaterial): RedirectResponse
    {
        $this->authorize('delete', $teachingMaterial);

        $this->deleteMedia($teachingMaterial->file_path);
        $teachingMaterial->delete();

        return redirect()->route('admin.teaching-materials.index')->with('status', 'Perangkat ajar berhasil dihapus.');
    }
}
