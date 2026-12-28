<?php

namespace App\Http\Controllers\Public;

use App\Data\PortalData;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $items = collect(PortalData::pengumuman())
            ->when($query !== '', fn (Collection $collection) => $collection->filter(function (array $post) use ($query) {
                $haystack = mb_strtolower($post['title'].' '.$post['excerpt']);
                return str_contains($haystack, mb_strtolower($query));
            }))
            ->values();

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 6;
        $posts = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.pengumuman.index', [
            'posts' => $posts,
            'query' => $query,
        ]);
    }

    public function show(string $slug): View
    {
        $post = collect(PortalData::pengumuman())->firstWhere('slug', $slug);
        abort_if($post === null, 404);

        $related = collect(PortalData::pengumuman())
            ->reject(fn (array $item) => $item['slug'] === $slug)
            ->take(3)
            ->values()
            ->all();

        return view('public.pengumuman.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
