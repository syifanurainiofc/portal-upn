<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sambutan = Page::query()->where('key', 'sambutan-pimpinan')->first();
        $paragraphs = preg_split('/\n\s*\n/', trim((string) $sambutan?->content)) ?: [];

        return view('public.home', [
            'slides' => HeroSlide::query()->orderBy('order')->get(),
            'pimpinan' => [
                'name' => config('portal.leader.name'),
                'role' => config('portal.leader.role'),
                'title' => config('portal.leader.title'),
                'image_url' => $sambutan?->image_url ?? asset('images/rektor_portrait.jpg'),
                'quote' => '"'.($paragraphs[0] ?? '').'"',
                'body' => implode(' ', array_slice($paragraphs, 1)),
                'stats' => [
                    ['value' => StudyProgram::query()->count().'+', 'label' => 'Program Studi Terakreditasi'],
                    ['value' => number_format(Post::query()->type('berita')->published()->count()), 'label' => 'Berita Terpublikasi'],
                    ['value' => number_format(TeachingMaterial::query()->published()->count()).'+', 'label' => 'Perangkat Ajar Terpublikasi'],
                ],
            ],
            'berita' => Post::query()->published()->type('berita')->latest('published_at')->take(2)->get(),
            'pengumuman' => Post::query()->published()->type('pengumuman')->latest('published_at')->take(4)->get(),
            'perangkatAjar' => TeachingMaterial::query()->published()->with('studyProgram')->latest()->take(3)->get(),
            'programStudi' => StudyProgram::query()->orderBy('name')->get(),
            'fasilitas' => Facility::query()->orderBy('name')->get(),
            'testimoni' => Testimonial::query()->orderBy('id')->get(),
        ]);
    }
}
