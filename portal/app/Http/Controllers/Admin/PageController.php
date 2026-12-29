<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends AdminController
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Page::class);

        $query = trim((string) $request->query('q', ''));

        $pages = Page::query()
            ->when($query !== '', fn ($q) => Search::apply($q, ['key', 'title', 'content'], $query))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.index', ['pages' => $pages, 'query' => $query]);
    }

    public function create(): View
    {
        $this->authorize('create', Page::class);

        return view('admin.pages.form', ['page' => null]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $this->authorize('create', Page::class);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug(new Page(), $data, $data['title']);

        if ($request->hasFile('image')) {
            $data['image_path'] = Media::upload($request->file('image'), 'images/pages');
        }

        unset($data['image']);

        Page::query()->create($data);

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil disimpan.');
    }

    public function edit(Page $page): View
    {
        $this->authorize('update', $page);

        return view('admin.pages.form', ['page' => $page]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $this->authorize('update', $page);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($page, $data, $data['title'], $page->id);

        if ($request->hasFile('image')) {
            $this->deleteMedia($page->image_path);
            $data['image_path'] = Media::upload($request->file('image'), 'images/pages');
        }

        unset($data['image']);

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorize('delete', $page);

        $this->deleteMedia($page->image_path);
        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dihapus.');
    }
}
