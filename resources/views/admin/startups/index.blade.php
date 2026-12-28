<x-layouts.admin title="Kelola Startup" active="admin.startups.index">
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Kelola Startup</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Direktori startup binaan inkubator mahasiswa.</p>
        </div>
        <x-button href="{{ route('admin.startups.create') }}" variant="primary" size="md" class="w-full sm:w-auto">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Startup</span>
        </x-button>
    </section>

    @if (session('status'))
        <div class="rounded-md bg-light-surface-container-lowest border border-emas p-gutter-md font-body text-body-md text-biru-tua" role="status">
            {{ session('status') }}
        </div>
    @endif

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <div class="p-gutter-md sm:p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <form method="GET" action="{{ route('admin.startups.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-gutter-sm w-full sm:max-w-md">
                <div class="flex flex-col gap-gutter-xs flex-1">
                    <label for="q" class="font-label text-label-md text-biru-tua">Pencarian</label>
                    <input id="q" name="q" type="search" value="{{ $q }}" maxlength="100"
                           placeholder="Cari nama, slug, pendiri, atau tahap..."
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
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Startup</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Pendiri</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Tahap</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Status</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $item)
                        @php
                            $logoPath = $item->logo;
                            $logoUrl = $logoPath
                                ? (str_starts_with($logoPath, 'images/') && is_file(public_path($logoPath))
                                    ? asset($logoPath)
                                    : Illuminate\Support\Facades\Storage::url($logoPath))
                                : asset('images/favicon.svg');
                        @endphp
                        <tr class="hover:bg-light-surface-container-low align-middle">
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md">
                                <div class="flex items-center gap-gutter-sm">
                                    <img src="{{ $logoUrl }}" alt="" class="w-11 h-11 rounded-DEFAULT bg-white border border-light-outline-variant object-contain p-1 shrink-0">
                                    <div class="flex flex-col min-w-0">
                                        <a href="{{ route('admin.startups.show', $item) }}" class="font-title text-title-md text-biru-tua hover:text-light-secondary">{{ $item->name }}</a>
                                        <span class="font-mono text-body-sm text-light-on-surface-variant break-all">{{ $item->slug }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface">{{ $item->founder_name }}</td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $item->stage }}</td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full font-label text-label-sm {{ $item->is_published ? 'bg-emas-muda text-on-emas-muda' : 'bg-light-surface-container text-light-on-surface-variant' }}">
                                        {{ $item->is_published ? 'Tayang' : 'Draf' }}
                                    </span>
                                    @if ($item->featured)
                                        <span class="font-body text-body-sm text-light-on-surface-variant">Unggulan</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end flex-wrap gap-gutter-xs">
                                    <a href="{{ route('admin.startups.edit', $item) }}" class="inline-flex items-center min-h-[40px] px-gutter-sm rounded-DEFAULT border border-light-outline-variant font-label text-label-md text-biru-tua hover:border-emas">Edit</a>
                                    <form method="POST" action="{{ route('admin.startups.destroy', $item) }}" onsubmit="return confirm('Hapus startup ini beserta produk terkait?')">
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
                                Data startup tidak ditemukan.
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
