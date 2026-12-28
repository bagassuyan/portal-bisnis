<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'page.min' => 'Nomor halaman minimal 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.posts.index')->withErrors($validator);
        }

        $q = trim((string) ($validator->validated()['q'] ?? ''));

        $items = Post::query()
            ->with('author')
            ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                ->where('title', 'like', "%{$q}%")
                ->orWhere('slug', 'like', "%{$q}%")
                ->orWhere('excerpt', 'like', "%{$q}%")
                ->orWhere('category', 'like', "%{$q}%")))
            ->latest('published_at')
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.posts.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.create', [
            'post' => new Post(['is_published' => true]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        if ($image) {
            $data['image'] = $image->store('posts');
        }

        $data['user_id'] = $request->user()->id;
        $data['is_published'] = $request->has('is_published')
            ? $request->boolean('is_published')
            : ($data['is_published'] ?? true);

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function show(Post $post): View
    {
        $post->load('author');

        return view('admin.posts.show', [
            'post' => $post,
        ]);
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => $this->categories(),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        if ($image) {
            $data['image'] = $image->store('posts');
        }

        if (array_key_exists('is_published', $data)) {
            $data['is_published'] = $request->boolean('is_published');
        }

        $isPublished = $data['is_published'] ?? $post->is_published;
        $publishedAt = array_key_exists('published_at', $data) ? $data['published_at'] : $post->published_at;
        if ($isPublished && empty($publishedAt)) {
            $data['published_at'] = now();
        }

        $oldImage = $post->image;
        $post->update($data);

        if (isset($data['image']) && filled($oldImage) && ! str_starts_with($oldImage, 'images/')) {
            Storage::disk()->delete($oldImage);
        }

        return redirect()->route('admin.posts.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $image = $post->image;
        $post->delete();

        if (filled($image) && ! str_starts_with($image, 'images/')) {
            Storage::disk()->delete($image);
        }

        return redirect()->route('admin.posts.index')
            ->with('status', 'Berita berhasil dihapus.');
    }

    private function categories(): array
    {
        return array_values(array_unique(array_merge(
            config('dummy.post_categories', []),
            Post::query()->distinct()->pluck('category')->all(),
        )));
    }
}
