<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends AdminController
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SiteLink::class);

        $query = trim((string) $request->query('q', ''));

        $links = SiteLink::query()
            ->when($query !== '', fn ($q) => Search::apply($q, ['label', 'url', 'category'], $query))
            ->orderBy('order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', ['links' => $links, 'query' => $query]);
    }

    public function create(): View
    {
        $this->authorize('create', SiteLink::class);

        return view('admin.site-links.form', [
            'link' => null,
            'categories' => config('portal.link_categories'),
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $this->authorize('create', SiteLink::class);

        SiteLink::query()->create($request->validated());

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil disimpan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        $this->authorize('update', $siteLink);

        return view('admin.site-links.form', [
            'link' => $siteLink,
            'categories' => config('portal.link_categories'),
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('update', $siteLink);

        $siteLink->update($request->validated());

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('delete', $siteLink);

        $siteLink->delete();

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil dihapus.');
    }
}
