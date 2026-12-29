<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends AdminController
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', HeroSlide::class);

        $query = trim((string) $request->query('q', ''));

        $slides = HeroSlide::query()
            ->when($query !== '', fn ($q) => Search::apply($q, ['title', 'subtitle'], $query))
            ->orderBy('order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', ['slides' => $slides, 'query' => $query]);
    }

    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return view('admin.hero-slides.form', ['slide' => null]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $this->authorize('create', HeroSlide::class);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = Media::upload($request->file('image'), 'images/hero-slides');
        }

        unset($data['image']);

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil disimpan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        $this->authorize('update', $heroSlide);

        return view('admin.hero-slides.form', ['slide' => $heroSlide]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('update', $heroSlide);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteMedia($heroSlide->image_path);
            $data['image_path'] = Media::upload($request->file('image'), 'images/hero-slides');
        }

        unset($data['image']);

        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('delete', $heroSlide);

        $this->deleteMedia($heroSlide->image_path);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil dihapus.');
    }
}
