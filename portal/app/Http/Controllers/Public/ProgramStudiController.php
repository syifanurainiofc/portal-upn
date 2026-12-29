<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    public function index(): View
    {
        return view('public.program-studi.index', [
            'programs' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::query()->where('slug', $slug)->firstOrFail();

        return view('public.program-studi.show', [
            'program' => $program,
        ]);
    }
}
