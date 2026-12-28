@php
    use Illuminate\Support\Facades\Storage;

    $imagePath = $announcement->image;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
            ? asset($imagePath)
            : Storage::url($imagePath))
        : null;
    $isLive = $announcement->is_published && $announcement->published_at !== null && $announcement->published_at->lte(now());
@endphp

<x-layouts.admin :title="'Detail '.$announcement->title" active="admin.announcements.index">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs min-w-0">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">{{ $announcement->title }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant break-all">{{ $announcement->slug }}</p>
        </div>
        <div class="flex flex-col sm:flex-row flex-wrap gap-gutter-sm">
            <x-button href="{{ route('admin.announcements.edit', $announcement) }}" variant="primary" size="md" class="w-full sm:w-auto">Edit Pengumuman</x-button>
            <x-button href="{{ route('admin.announcements.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Kembali</x-button>
        </div>
    </section>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Status</dt>
                <dd class="font-body text-body-md text-biru-tua font-semibold">{{ $isLive ? 'Tayang (Published)' : 'Draf' }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Kategori</dt>
                <dd class="font-body text-body-md text-biru-tua">{{ $announcement->category }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Penulis</dt>
                <dd class="font-body text-body-md text-biru-tua">{{ $announcement->author?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Tanggal Terbit</dt>
                <dd class="font-body text-body-md text-biru-tua">{{ $announcement->published_at?->translatedFormat('d F Y H:i') ?? 'Belum ditentukan' }}</dd>
            </div>
        </dl>

        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $announcement->image_alt ?: $announcement->title }}" class="w-full max-h-80 rounded-md object-cover border border-light-outline-variant">
        @endif

        <div class="border-t border-light-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-lg text-biru-tua">Ringkasan</h2>
            <p class="font-body text-body-md text-light-on-surface">{{ $announcement->summary }}</p>
        </div>

        @if (filled($announcement->content))
            <div class="border-t border-light-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
                <h2 class="font-title text-title-lg text-biru-tua">Isi Lengkap</h2>
                <div class="isi-berita">
                    @foreach (preg_split('/\R+/', trim((string) $announcement->content), -1, PREG_SPLIT_NO_EMPTY) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($isLive)
            <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap gap-gutter-sm">
                <x-button href="{{ route('pengumuman.show', $announcement->slug) }}" variant="navy" size="md">Lihat di Halaman Publik</x-button>
            </div>
        @endif
    </section>
</x-layouts.admin>
