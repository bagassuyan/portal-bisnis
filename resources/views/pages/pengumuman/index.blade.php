@php
    use Illuminate\Support\Facades\Storage;
@endphp

<x-layouts.public title="Pengumuman Kampus" meta-description="Pengumuman resmi Sekolah Tinggi Bisnis Nusantara seputar penerimaan mahasiswa, seleksi inkubator, beasiswa, dan agenda akademik.">
    <x-page-hero
        title="Pengumuman Kampus"
        subtitle="Informasi resmi seputar penerimaan mahasiswa baru, seleksi inkubator, beasiswa, dan kegiatan akademik STBN."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Pengumuman'],
        ]">
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-emas">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">campaign</span>
            {{ $totalPublished }} Pengumuman Terbit
        </span>
    </x-page-hero>

    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg">
            <form action="{{ route('pengumuman.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-end gap-gutter-md">
                <div class="flex-1 flex flex-col gap-gutter-xs">
                    <label for="q" class="font-label text-label-md text-biru-tua">Kata Kunci Pengumuman</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-gutter-sm top-1/2 -translate-y-1/2 text-light-on-surface-variant text-[20px]" aria-hidden="true">search</span>
                        <input type="text"
                               id="q"
                               name="q"
                               value="{{ old('q', request('q')) }}"
                               maxlength="100"
                               placeholder="Cari judul atau ringkasan pengumuman..."
                               class="w-full min-h-[44px] pl-10 pr-gutter-md py-gutter-sm rounded-DEFAULT border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface placeholder:text-light-outline focus:border-emas focus:ring-emas">
                    </div>
                </div>
                <div class="flex flex-row items-center gap-gutter-sm">
                    <x-button type="submit" variant="primary" size="md" class="flex-1 sm:flex-none">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                        <span>Cari</span>
                    </x-button>
                    @if (request()->filled('q'))
                        <x-button :href="route('pengumuman.index')" variant="outline" size="md">Reset</x-button>
                    @endif
                </div>
            </form>
        </div>

        @if ($errors->any())
            <div class="rounded-md bg-light-error-container text-light-on-error-container border border-light-error/30 p-gutter-md font-body text-body-md" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan <span class="font-semibold text-biru-tua">{{ $announcements->firstItem() ?? 0 }}&ndash;{{ $announcements->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-biru-tua">{{ $announcements->total() }}</span> pengumuman
                    @if (request()->filled('q'))
                        dengan kata kunci &ldquo;{{ request('q') }}&rdquo;
                    @endif
                </p>
            </div>

            @if ($announcements->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($announcements as $announcement)
                        @php
                            $imagePath = $announcement->image;
                            $imageUrl = $imagePath
                                ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
                                    ? asset($imagePath)
                                    : Storage::url($imagePath))
                                : null;
                            $date = $announcement->published_at;
                        @endphp
                        <article class="h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col hover:border-emas transition-colors duration-state-change">
                            @if ($imageUrl)
                                <a href="{{ route('pengumuman.show', $announcement->slug) }}" class="block overflow-hidden bg-light-surface-container">
                                    <img src="{{ $imageUrl }}" alt="{{ $announcement->image_alt ?: $announcement->title }}" loading="lazy" class="w-full h-44 object-cover">
                                </a>
                            @endif
                            <div class="p-gutter-md sm:p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-sm">
                                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                        <x-badge variant="status">{{ $announcement->category }}</x-badge>
                                        @if ($date)
                                            <time datetime="{{ $date->toIso8601String() }}" class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                                                {{ $date->locale('id')->translatedFormat('d M Y') }}
                                            </time>
                                        @endif
                                    </div>
                                    <h2 class="font-title text-title-lg text-biru-tua">
                                        <a href="{{ route('pengumuman.show', $announcement->slug) }}" class="hover:text-light-secondary transition-colors duration-state-change">
                                            {{ $announcement->title }}
                                        </a>
                                    </h2>
                                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $announcement->summary }}</p>
                                </div>
                                <a href="{{ route('pengumuman.show', $announcement->slug) }}" class="font-label text-label-md text-biru-tua inline-flex items-center gap-gutter-xs hover:text-light-secondary">
                                    Baca Pengumuman
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pt-gutter-sm flex justify-center overflow-x-auto">
                    {{ $announcements->links() }}
                </div>
            @else
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl flex flex-col items-center text-center gap-gutter-md">
                    <div class="w-16 h-16 rounded-full bg-light-surface-container flex items-center justify-center text-biru-tua">
                        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">campaign</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-md">
                        <h2 class="font-title text-title-lg text-biru-tua">Pengumuman tidak ditemukan</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman yang sesuai dengan pencarian Anda.</p>
                    </div>
                    <x-button :href="route('pengumuman.index')" variant="navy" size="md">Tampilkan Semua Pengumuman</x-button>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
