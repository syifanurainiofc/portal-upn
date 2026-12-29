<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\View\View;

class DashboardController extends AdminController
{
    public function index(): View
    {
        $user = auth()->user();

        return view('admin.dashboard', [
            'stats' => [
                'berita' => Post::query()->type('berita')->count(),
                'pengumuman' => Post::query()->type('pengumuman')->count(),
                'program_studi' => StudyProgram::query()->count(),
                'perangkat_ajar' => TeachingMaterial::query()->count(),
                'total_unduhan' => (int) TeachingMaterial::query()->sum('download_count'),
                'halaman_statis' => Page::query()->count(),
            ],
            'recentPosts' => Post::query()
                ->latest('published_at')
                ->latest()
                ->take(5)
                ->get(),
            'topMaterials' => $user?->isAdmin()
                ? TeachingMaterial::query()
                    ->with('studyProgram')
                    ->orderByDesc('download_count')
                    ->latest()
                    ->take(5)
                    ->get()
                : collect(),
        ]);
    }
}
