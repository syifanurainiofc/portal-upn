<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends AdminController
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        $query = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($query !== '', fn ($q) => Search::apply($q, ['name', 'faculty', 'description'], $query))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', ['programs' => $programs, 'query' => $query]);
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.study-programs.form', [
            'program' => null,
            'degrees' => config('portal.degrees'),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $this->authorize('create', StudyProgram::class);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug(new StudyProgram(), $data, $data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = Media::upload($request->file('image'), 'images/study-programs');
        }

        unset($data['image']);

        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil disimpan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $this->authorize('update', $studyProgram);

        return view('admin.study-programs.form', [
            'program' => $studyProgram,
            'degrees' => config('portal.degrees'),
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('update', $studyProgram);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($studyProgram, $data, $data['name'], $studyProgram->id);

        if ($request->hasFile('image')) {
            $this->deleteMedia($studyProgram->image_path);
            $data['image_path'] = Media::upload($request->file('image'), 'images/study-programs');
        }

        unset($data['image']);

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('delete', $studyProgram);

        $this->deleteMedia($studyProgram->image_path);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
