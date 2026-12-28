<?php

namespace App\Http\Controllers\Public;

use App\Data\PortalData;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    public function index(): View
    {
        return view('public.program-studi.index', [
            'programs' => PortalData::studyPrograms(),
        ]);
    }

    public function show(string $slug): View
    {
        $program = collect(PortalData::studyPrograms())->firstWhere('slug', $slug);
        abort_if($program === null, 404);

        return view('public.program-studi.show', [
            'program' => $program,
        ]);
    }
}
