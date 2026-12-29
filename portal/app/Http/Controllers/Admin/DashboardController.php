<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\View\View;

class DashboardController extends AdminController
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'berita' => Post::query()->type('berita')->count(),
                'pengumuman' => Post::query()->type('pengumuman')->count(),
                'program_studi' => StudyProgram::query()->count(),
                'perangkat_ajar' => TeachingMaterial::query()->count(),
                'total_unduhan' => (int) TeachingMaterial::query()->sum('download_count'),
            ],
        ]);
    }
}
