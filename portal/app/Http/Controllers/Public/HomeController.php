<?php

namespace App\Http\Controllers\Public;

use App\Data\PortalData;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'slides' => PortalData::heroSlides(),
            'pimpinan' => PortalData::sambutanPimpinan(),
            'berita' => array_slice(PortalData::berita(), 0, 2),
            'pengumuman' => array_slice(PortalData::pengumuman(), 0, 4),
            'perangkatAjar' => array_slice(PortalData::teachingMaterials(), 0, 3),
            'programStudi' => PortalData::studyPrograms(),
            'fasilitas' => PortalData::facilities(),
            'testimoni' => PortalData::testimonials(),
        ]);
    }
}
