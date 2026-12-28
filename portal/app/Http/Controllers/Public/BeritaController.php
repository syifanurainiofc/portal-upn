<?php

namespace App\Http\Controllers\Public;

use App\Data\PortalData;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', 'Semua Kategori'));

        $items = collect(PortalData::berita())
            ->when($query !== '', fn (Collection $collection) => $collection->filter(function (array $post) use ($query) {
                $haystack = mb_strtolower($post['title'].' '.$post['excerpt']);
                return str_contains($haystack, mb_strtolower($query));
            }))
            ->when($category !== '' && $category !== 'Semua Kategori', fn (Collection $collection) => $collection->where('category', $category))
            ->values();

        $featured = $items->firstWhere('featured', true) ?? $items->first();
        $others = $featured
            ? $items->reject(fn (array $post) => $post['slug'] === $featured['slug'])->values()
            : $items;

        return view('public.berita.index', [
            'featured' => $featured,
            'posts' => $this->paginate($others, 6, $request),
            'categories' => collect(PortalData::berita())->pluck('category')->unique()->values()->all(),
            'activeCategory' => $category,
            'query' => $query,
        ]);
    }

    public function show(string $slug): View
    {
        $post = collect(PortalData::berita())->firstWhere('slug', $slug);
        abort_if($post === null, 404);

        $related = collect(PortalData::berita())
            ->reject(fn (array $item) => $item['slug'] === $slug)
            ->take(3)
            ->values()
            ->all();

        return view('public.berita.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }

    private function paginate(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $page = max(1, (int) $request->query('page', 1));
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $paginator;
    }
}
