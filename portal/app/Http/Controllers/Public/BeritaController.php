<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Search;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', 'Semua Kategori'));

        $filtered = $this->baseQuery()
            ->when($query !== '', fn (Builder $q) => Search::apply($q, ['title', 'excerpt', 'content', 'category'], $query))
            ->when(
                $category !== '' && $category !== 'Semua Kategori',
                fn (Builder $q) => $q->where('category', $category)
            )
            ->latest('published_at');

        $featured = (clone $filtered)->first();
        $posts = (clone $filtered)
            ->when($featured, fn (Builder $q) => $q->whereKeyNot($featured->id))
            ->paginate(6)
            ->withQueryString();

        $categories = $this->baseQuery()
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->values()
            ->all();

        return view('public.berita.index', [
            'featured' => $featured,
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $category,
            'query' => $query,
        ]);
    }

    public function show(string $slug): View
    {
        $post = $this->baseQuery()->where('slug', $slug)->firstOrFail();

        $related = (clone $this->baseQuery())
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.berita.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }

    private function baseQuery(): Builder
    {
        return Post::query()->published()->type('berita');
    }
}
