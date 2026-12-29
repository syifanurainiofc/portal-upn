<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends AdminController
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Testimonial::class);

        $query = trim((string) $request->query('q', ''));

        $testimonials = Testimonial::query()
            ->when($query !== '', fn ($q) => Search::apply($q, ['name', 'role', 'content'], $query))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', ['testimonials' => $testimonials, 'query' => $query]);
    }

    public function create(): View
    {
        $this->authorize('create', Testimonial::class);

        return view('admin.testimonials.form', ['testimonial' => null]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $this->authorize('create', Testimonial::class);

        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $data['avatar_path'] = Media::upload($request->file('avatar'), 'avatars');
        }

        unset($data['avatar']);

        Testimonial::query()->create($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil disimpan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        $this->authorize('update', $testimonial);

        return view('admin.testimonials.form', ['testimonial' => $testimonial]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('update', $testimonial);

        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $this->deleteMedia($testimonial->avatar_path);
            $data['avatar_path'] = Media::upload($request->file('avatar'), 'avatars');
        }

        unset($data['avatar']);

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('delete', $testimonial);

        $this->deleteMedia($testimonial->avatar_path);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }
}
