<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        return view('public.fasilitas.index', [
            'facilities' => Facility::query()->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $facility = Facility::query()->where('slug', $slug)->firstOrFail();

        return view('public.fasilitas.show', [
            'facility' => $facility,
        ]);
    }
}
