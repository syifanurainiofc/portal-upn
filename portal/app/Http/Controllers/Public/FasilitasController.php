<?php

namespace App\Http\Controllers\Public;

use App\Data\PortalData;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        return view('public.fasilitas.index', [
            'facilities' => PortalData::facilities(),
        ]);
    }

    public function show(string $slug): View
    {
        $facility = collect(PortalData::facilities())->firstWhere('slug', $slug);
        abort_if($facility === null, 404);

        return view('public.fasilitas.show', [
            'facility' => $facility,
        ]);
    }
}
