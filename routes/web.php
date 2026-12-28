<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StartupController as AdminStartupController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ProductController as PublicProductController;
use App\Http\Controllers\StartupController as PublicStartupController;
use App\Models\Product;
use App\Models\Startup;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    $dummy = config('dummy');

    $posts = collect($dummy['posts'])
        ->sortByDesc('published_at')
        ->take(3)
        ->values();

    $announcements = collect($dummy['announcements'])
        ->sortByDesc('published_at')
        ->values();

    $startups = Startup::query()
        ->published()
        ->orderByDesc('featured')
        ->orderBy('id')
        ->take(3)
        ->get();

    $products = Product::query()
        ->published()
        ->whereHas('startup', fn ($query) => $query->published())
        ->with('startup')
        ->orderBy('id')
        ->take(4)
        ->get();

    return view('pages.beranda', [
        'site' => $dummy['site'],
        'stats' => $dummy['stats'],
        'sambutan' => $dummy['sambutan'],
        'visionMission' => $dummy['vision_mission'],
        'studyPrograms' => $dummy['study_programs'],
        'facilities' => $dummy['facilities'],
        'announcements' => $announcements,
        'posts' => $posts,
        'startups' => $startups,
        'products' => $products,
    ]);
})->name('beranda');

Route::get('/berita', function (Request $request) {
    $categories = config('dummy.post_categories');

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

    $items = collect(config('dummy.posts'))
        ->sortByDesc('published_at')
        ->when($kategori, fn ($items, $kategori) => $items->where('category', $kategori))
        ->when($q !== '', function ($items) use ($q) {
            $keyword = mb_strtolower($q);

            return $items->filter(fn (array $post) => str_contains(mb_strtolower($post['title']), $keyword)
                || str_contains(mb_strtolower($post['excerpt']), $keyword));
        })
        ->values();

    $perPage = 6;
    $page = (int) ($validated['page'] ?? 1);
    $posts = new LengthAwarePaginator(
        $items->forPage($page, $perPage)->values(),
        $items->count(),
        $perPage,
        $page,
        [
            'path' => $request->url(),
            'pageName' => 'page',
            'query' => $request->except('page'),
        ]
    );

    return view('pages.berita.index', [
        'posts' => $posts,
        'categories' => $categories,
        'totalPublished' => count(config('dummy.posts')),
    ]);
})->name('berita.index');

Route::get('/berita/{slug}', function (string $slug) {
    $allPosts = collect(config('dummy.posts'))->sortByDesc('published_at')->values();
    $post = $allPosts->firstWhere('slug', $slug);

    abort_if(! $post, 404);

    $related = $allPosts
        ->where('category', $post['category'])
        ->where('slug', '!=', $slug)
        ->take(3)
        ->values();

    if ($related->count() < 3) {
        $extra = $allPosts
            ->where('slug', '!=', $slug)
            ->reject(fn (array $item) => $related->contains('slug', $item['slug']))
            ->take(3 - $related->count());
        $related = $related->concat($extra)->values();
    }

    $latestPosts = $allPosts
        ->where('slug', '!=', $slug)
        ->take(4)
        ->values();

    return view('pages.berita.show', [
        'post' => $post,
        'related' => $related,
        'latestPosts' => $latestPosts,
    ]);
})->name('berita.show');

Route::get('/startup', [PublicStartupController::class, 'index'])->name('startup.index');
Route::get('/startup/{slug}', [PublicStartupController::class, 'show'])->name('startup.show');

Route::get('/produk', [PublicProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{slug}', [PublicProductController::class, 'show'])->name('produk.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,2')
        ->name('login.attempt');
});

Route::middleware('auth')->post('/logout', [LogoutController::class, 'store'])->name('logout');

Route::middleware(['auth', 'role:admin,editor'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/berita', [ModuleController::class, 'index'])
        ->defaults('module', 'berita')
        ->name('posts.index');
    Route::get('/pengumuman', [ModuleController::class, 'index'])
        ->defaults('module', 'pengumuman')
        ->name('announcements.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('startup', AdminStartupController::class)
        ->parameters(['startup' => 'startup'])
        ->names('startups');
    Route::resource('produk', AdminProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('products');
    Route::get('/program-studi', [ModuleController::class, 'index'])
        ->defaults('module', 'program-studi')
        ->name('study-programs.index');
    Route::get('/fasilitas', [ModuleController::class, 'index'])
        ->defaults('module', 'fasilitas')
        ->name('facilities.index');
    Route::get('/pengaturan', [ModuleController::class, 'index'])
        ->defaults('module', 'pengaturan')
        ->name('settings.index');
});
