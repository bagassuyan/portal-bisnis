<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $categories = array_values(array_unique(array_merge(
            config('dummy.post_categories', []),
            Post::query()->published()->distinct()->pluck('category')->all(),
        )));

        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', Rule::in($categories)],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'kategori.in' => 'Kategori berita yang dipilih tidak valid.',
            'page.min' => 'Nomor halaman minimal 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('berita.index')
                ->withErrors($validator)
                ->withInput($request->except('page'));
        }

        $validated = $validator->validated();
        $q = trim((string) ($validated['q'] ?? ''));
        $kategori = $validated['kategori'] ?? null;

        $posts = Post::query()
            ->published()
            ->with('author')
            ->when($kategori, fn (Builder $query, string $kategori) => $query->where('category', $kategori))
            ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                ->where('title', 'like', "%{$q}%")
                ->orWhere('excerpt', 'like', "%{$q}%")
                ->orWhere('content', 'like', "%{$q}%")))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('pages.berita.index', [
            'posts' => $posts,
            'categories' => $categories,
            'totalPublished' => Post::query()->published()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->with('author')
            ->where('category', $post->category)
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $extra = Post::query()
                ->published()
                ->with('author')
                ->whereKeyNot($post->id)
                ->whereNotIn('id', $related->modelKeys())
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3 - $related->count())
                ->get();
            $related = $related->concat($extra)->values();
        }

        $latestPosts = Post::query()
            ->published()
            ->with('author')
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('pages.berita.show', [
            'post' => $post,
            'related' => $related,
            'latestPosts' => $latestPosts,
        ]);
    }
}
