<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Search;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $posts = $this->baseQuery()
            ->when($query !== '', fn (Builder $q) => Search::apply($q, ['title', 'excerpt', 'content'], $query))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('public.pengumuman.index', [
            'posts' => $posts,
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

        return view('public.pengumuman.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }

    private function baseQuery(): Builder
    {
        return Post::query()->published()->type('pengumuman');
    }
}
