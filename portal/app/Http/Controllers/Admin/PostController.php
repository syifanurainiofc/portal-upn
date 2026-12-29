<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\Media;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends AdminController
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $query = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));
        $category = trim((string) $request->query('category', ''));

        $posts = Post::query()
            ->when($query !== '', fn ($q) => Search::apply($q, ['title', 'excerpt', 'content', 'category'], $query))
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'query' => $query,
            'type' => $type,
            'category' => $category,
            'categories' => config('portal.post_categories'),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.form', [
            'post' => null,
            'categories' => config('portal.post_categories'),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $this->authorize('create', Post::class);

        $data = $this->prepareData($request->validated(), $request, null);
        $data['slug'] = $this->uniqueSlug(new Post(), $data, $data['title']);
        $data['user_id'] = $request->user()->id;

        Post::query()->create($data);

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('admin.posts.form', [
            'post' => $post,
            'categories' => config('portal.post_categories'),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $data = $this->prepareData($request->validated(), $request, $post);
        $data['slug'] = $this->uniqueSlug($post, $data, $data['title'], $post->id);

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $this->deleteMedia($post->image_path);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil dihapus.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareData(array $validated, Request $request, ?Post $post): array
    {
        $published = (bool) ($validated['is_published'] ?? false);
        $validated['published_at'] = $published
            ? ($validated['published_at'] ?? $post?->published_at ?? now())
            : null;

        unset($validated['is_published']);

        if ($request->hasFile('image')) {
            $this->deleteMedia($post?->image_path);
            $validated['image_path'] = Media::upload($request->file('image'), 'images/posts');
        }

        unset($validated['image']);

        return $validated;
    }
}
