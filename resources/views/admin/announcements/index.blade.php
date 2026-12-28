<x-layouts.admin title="Kelola Pengumuman" active="admin.announcements.index">
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Kelola Pengumuman</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Terbitkan informasi resmi dan pengumuman kampus untuk publik.</p>
        </div>
        <x-button href="{{ route('admin.announcements.create') }}" variant="primary" size="md" class="w-full sm:w-auto">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Pengumuman</span>
        </x-button>
    </section>

    @if (session('status'))
        <div class="rounded-md bg-light-surface-container-lowest border border-emas p-gutter-md font-body text-body-md text-biru-tua" role="status">
            {{ session('status') }}
        </div>
    @endif

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <div class="p-gutter-md sm:p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-gutter-sm w-full sm:max-w-md">
                <div class="flex flex-col gap-gutter-xs flex-1">
                    <label for="q" class="font-label text-label-md text-biru-tua">Pencarian</label>
                    <input id="q" name="q" type="search" value="{{ $q }}" maxlength="100"
                           placeholder="Cari judul, slug, kategori, atau ringkasan..."
                           class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('q') ? 'border-light-error' : 'border-light-outline-variant' }}">
                </div>
                <x-button type="submit" variant="navy" size="md">Cari</x-button>
            </form>
            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                Menampilkan {{ $items->firstItem() ?? 0 }}&ndash;{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }}
            </span>
        </div>

        @if ($errors->any())
            <div role="alert" class="mx-gutter-md sm:mx-gutter-lg mt-gutter-md rounded-DEFAULT bg-light-error-container text-light-on-error-container px-gutter-md py-gutter-sm font-body text-body-md">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[760px]">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Pengumuman</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Kategori</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Penulis</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Status</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $item)
                        @php
                            $imagePath = $item->image;
                            $imageUrl = $imagePath
                                ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
                                    ? asset($imagePath)
                                    : Illuminate\Support\Facades\Storage::url($imagePath))
                                : null;
                            $isLive = $item->is_published && $item->published_at !== null && $item->published_at->lte(now());
                        @endphp
                        <tr class="hover:bg-light-surface-container-low align-middle">
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md">
                                <div class="flex items-center gap-gutter-sm">
                                    @if ($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="" class="w-14 h-11 rounded-DEFAULT bg-light-surface border border-light-outline-variant object-cover shrink-0">
                                    @endif
                                    <div class="flex flex-col min-w-0">
                                        <a href="{{ route('admin.announcements.show', $item) }}" class="font-title text-title-md text-biru-tua hover:text-light-secondary">{{ $item->title }}</a>
                                        <span class="font-mono text-body-sm text-light-on-surface-variant break-all">{{ $item->slug }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface">{{ $item->category }}</td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $item->author?->name ?? '—' }}</td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full font-label text-label-sm {{ $isLive ? 'bg-emas-muda text-on-emas-muda' : 'bg-light-surface-container text-light-on-surface-variant' }}">
                                        {{ $isLive ? 'Tayang' : 'Draf' }}
                                    </span>
                                    <span class="font-mono text-body-sm text-light-on-surface-variant">
                                        {{ $item->published_at?->format('d/m/Y H:i') ?? 'Belum dijadwalkan' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end flex-wrap gap-gutter-xs">
                                    <a href="{{ route('admin.announcements.show', $item) }}" class="inline-flex items-center min-h-[40px] px-gutter-sm rounded-DEFAULT border border-light-outline-variant font-label text-label-md text-biru-tua hover:border-emas">Detail</a>
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="inline-flex items-center min-h-[40px] px-gutter-sm rounded-DEFAULT border border-light-outline-variant font-label text-label-md text-biru-tua hover:border-emas">Edit</a>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center min-h-[40px] px-gutter-sm rounded-DEFAULT border border-light-error/40 font-label text-label-md text-light-error hover:bg-light-error-container">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-section text-center font-body text-body-md text-light-on-surface-variant">
                                Data pengumuman tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="px-gutter-md sm:px-gutter-lg py-gutter-md border-t border-light-outline-variant overflow-x-auto">
                {{ $items->links() }}
            </div>
        @endif
    </section>
</x-layouts.admin>
