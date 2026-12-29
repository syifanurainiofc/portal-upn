<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends AdminController
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Facility::class);

        $query = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($query !== '', fn ($q) => Search::apply($q, ['name', 'description'], $query))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', ['facilities' => $facilities, 'query' => $query]);
    }

    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return view('admin.facilities.form', ['facility' => null]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $this->authorize('create', Facility::class);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug(new Facility(), $data, $data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = Media::upload($request->file('image'), 'images/facilities');
        }

        unset($data['image']);

        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil disimpan.');
    }

    public function edit(Facility $facility): View
    {
        $this->authorize('update', $facility);

        return view('admin.facilities.form', ['facility' => $facility]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $this->authorize('update', $facility);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($facility, $data, $data['name'], $facility->id);

        if ($request->hasFile('image')) {
            $this->deleteMedia($facility->image_path);
            $data['image_path'] = Media::upload($request->file('image'), 'images/facilities');
        }

        unset($data['image']);

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->authorize('delete', $facility);

        $this->deleteMedia($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
