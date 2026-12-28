<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Startup;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ModuleController extends Controller
{
    private const MODULES = [
        'berita' => [
            'title' => 'Berita',
            'description' => 'Tinjau berita kampus, agenda, dan publikasi inkubator.',
            'placeholder' => 'Cari judul atau ringkasan berita...',
            'columns' => ['Judul', 'Kategori', 'Penulis', 'Diterbitkan'],
            'route' => 'admin.posts.index',
        ],
        'pengumuman' => [
            'title' => 'Pengumuman',
            'description' => 'Tinjau pengumuman resmi Sekolah Tinggi Bisnis Nusantara.',
            'placeholder' => 'Cari judul atau ringkasan pengumuman...',
            'columns' => ['Judul', 'Kategori', 'Penulis', 'Diterbitkan'],
            'route' => 'admin.announcements.index',
        ],
        'startup' => [
            'title' => 'Startup',
            'description' => 'Direktori startup binaan inkubator mahasiswa.',
            'placeholder' => 'Cari nama, pendiri, atau tahap startup...',
            'columns' => ['Nama', 'Pendiri', 'Tahap', 'Status'],
            'route' => 'admin.startups.index',
        ],
        'produk' => [
            'title' => 'Produk',
            'description' => 'Katalog produk yang dikembangkan oleh startup binaan.',
            'placeholder' => 'Cari nama produk...',
            'columns' => ['Nama', 'Startup', 'Harga'],
            'route' => 'admin.products.index',
        ],
        'program-studi' => [
            'title' => 'Program Studi',
            'description' => 'Daftar program studi dan jenjang pendidikan.',
            'placeholder' => 'Cari nama program studi...',
            'columns' => ['Nama', 'Jenjang', 'Durasi'],
            'route' => 'admin.study-programs.index',
        ],
        'fasilitas' => [
            'title' => 'Fasilitas',
            'description' => 'Fasilitas penunjang akademik dan inkubator bisnis.',
            'placeholder' => 'Cari nama fasilitas...',
            'columns' => ['Nama', 'Deskripsi', 'Urutan'],
            'route' => 'admin.facilities.index',
        ],
        'pengaturan' => [
            'title' => 'Pengaturan Situs',
            'description' => 'Konfigurasi konten publik portal.',
            'placeholder' => 'Cari kunci atau grup pengaturan...',
            'columns' => ['Grup', 'Kunci', 'Nilai'],
            'route' => 'admin.settings.index',
        ],
    ];

    public function index(Request $request, string $module): View|RedirectResponse
    {
        $config = self::MODULES[$module];

        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'page.min' => 'Nomor halaman minimal 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->route($config['route'])->withErrors($validator);
        }

        $q = trim((string) ($validator->validated()['q'] ?? ''));
        $items = $this->query($module, $q)->paginate(8)->withQueryString();

        $items->getCollection()->transform(fn ($item): array => [
            'label' => $this->label($module, $item),
            'cells' => $this->cells($module, $item),
        ]);

        return view('admin.content', [
            'module' => $module,
            'title' => $config['title'],
            'description' => $config['description'],
            'placeholder' => $config['placeholder'],
            'columns' => $config['columns'],
            'active' => $config['route'],
            'items' => $items,
            'q' => $q,
        ]);
    }

    private function query(string $module, string $q): Builder
    {
        return match ($module) {
            'berita' => Post::query()
                ->with('author')
                ->latest('published_at')
                ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                    ->where('title', 'like', "%{$q}%")
                    ->orWhere('excerpt', 'like', "%{$q}%"))),
            'pengumuman' => Announcement::query()
                ->with('author')
                ->latest('published_at')
                ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                    ->where('title', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%"))),
            'startup' => Startup::query()
                ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('founder_name', 'like', "%{$q}%")
                    ->orWhere('stage', 'like', "%{$q}%"))),
            'produk' => Product::query()
                ->with('startup')
                ->when($q !== '', fn (Builder $query) => $query->where('name', 'like', "%{$q}%")),
            'program-studi' => StudyProgram::query()
                ->when($q !== '', fn (Builder $query) => $query->where('name', 'like', "%{$q}%")),
            'fasilitas' => Facility::query()
                ->orderBy('sort_order')
                ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%"))),
            'pengaturan' => SiteSetting::query()
                ->orderBy('group')
                ->orderBy('key')
                ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                    ->where('key', 'like', "%{$q}%")
                    ->orWhere('group', 'like', "%{$q}%")
                    ->orWhere('value', 'like', "%{$q}%"))),
        };
    }

    private function label(string $module, $item): string
    {
        return match ($module) {
            'berita', 'pengumuman' => (string) $item->title,
            'startup', 'produk', 'program-studi', 'fasilitas' => (string) $item->name,
            'pengaturan' => (string) $item->key,
        };
    }

    private function cells(string $module, $item): array
    {
        return match ($module) {
            'berita', 'pengumuman' => [
                $item->title,
                $item->category,
                $item->author?->name ?? '—',
                $item->published_at?->translatedFormat('d M Y') ?? '—',
            ],
            'startup' => [
                $item->name,
                $item->founder_name,
                $item->stage,
                $item->is_published ? 'Tayang' : 'Draf',
            ],
            'produk' => [
                $item->name,
                $item->startup?->name ?? '—',
                'Rp '.number_format((int) $item->price, 0, ',', '.'),
            ],
            'program-studi' => [
                $item->name,
                $item->degree ?? '—',
                $item->duration ?? '—',
            ],
            'fasilitas' => [
                $item->name,
                $item->description ?? '—',
                (string) $item->sort_order,
            ],
            'pengaturan' => [
                $item->group,
                $item->key,
                $item->value,
            ],
        };
    }
}
