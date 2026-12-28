<x-layouts.public title="Berita Kampus" meta-description="Kumpulan berita terbaru, agenda akademik, capaian mahasiswa, dan kegiatan inkubator bisnis Sekolah Tinggi Bisnis Nusantara.">
    <x-page-hero
        title="Berita & Agenda Kampus"
        subtitle="Kabar terbaru kegiatan akademik, seminar bisnis, kemitraan industri, dan capaian mahasiswa STBN."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Berita'],
        ]">
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-emas">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">newspaper</span>
            {{ $totalPublished }} Berita Terbit
        </span>
    </x-page-hero>

    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
        <!-- Filter & Pencarian -->
        <div class="flex flex-col gap-gutter-md">
            <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg">
                <form action="{{ route('berita.index') }}" method="GET" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
                    <div class="lg:col-span-5 flex flex-col gap-gutter-xs">
                        <label for="q" class="font-label text-label-md text-biru-tua">Kata Kunci</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-gutter-sm top-1/2 -translate-y-1/2 text-light-on-surface-variant text-[20px]" aria-hidden="true">search</span>
                            <input type="text"
                                   id="q"
                                   name="q"
                                   value="{{ old('q', request('q')) }}"
                                   maxlength="100"
                                   placeholder="Cari judul atau isi berita..."
                                   class="w-full min-h-[44px] pl-10 pr-gutter-md py-gutter-sm rounded-DEFAULT border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface placeholder:text-light-outline focus:border-emas focus:ring-emas">
                        </div>
                    </div>

                    <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
                        <label for="kategori" class="font-label text-label-md text-biru-tua">Kategori</label>
                        <select id="kategori"
                                name="kategori"
                                class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded-DEFAULT border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface focus:border-emas focus:ring-emas">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(old('kategori', request('kategori')) === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-4 flex flex-row items-center gap-gutter-sm">
                        <x-button type="submit" variant="primary" size="md" class="flex-1">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                            <span>Cari</span>
                        </x-button>
                        @if (request()->filled('q') || request()->filled('kategori'))
                            <x-button :href="route('berita.index')" variant="outline" size="md">Reset</x-button>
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

            <!-- Pil Kategori Cepat -->
            <div class="flex flex-wrap items-center gap-gutter-xs" aria-label="Filter kategori cepat">
                <a href="{{ route('berita.index', array_filter(['q' => request('q')])) }}"
                   class="px-gutter-md py-gutter-xs min-h-[36px] inline-flex items-center rounded-full font-label text-label-md border transition-colors duration-state-change {{ ! request()->filled('kategori') ? 'bg-biru-tua text-on-biru-tua border-biru-tua' : 'bg-light-surface-container-lowest text-biru-tua border-light-outline-variant hover:border-emas' }}">
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('berita.index', array_filter(['kategori' => $category, 'q' => request('q')])) }}"
                       class="px-gutter-md py-gutter-xs min-h-[36px] inline-flex items-center rounded-full font-label text-label-md border transition-colors duration-state-change {{ request('kategori') === $category ? 'bg-biru-tua text-on-biru-tua border-biru-tua' : 'bg-light-surface-container-lowest text-biru-tua border-light-outline-variant hover:border-emas' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Daftar Kartu Berita -->
        <div class="flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan <span class="font-semibold text-biru-tua">{{ $posts->firstItem() ?? 0 }}&ndash;{{ $posts->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-biru-tua">{{ $posts->total() }}</span> berita
                    @if (request()->filled('kategori'))
                        kategori <span class="font-semibold text-biru-tua">{{ request('kategori') }}</span>
                    @endif
                    @if (request()->filled('q'))
                        dengan kata kunci &ldquo;{{ request('q') }}&rdquo;
                    @endif
                </p>
            </div>

            @if ($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                <div class="pt-gutter-sm flex justify-center overflow-x-auto">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl flex flex-col items-center text-center gap-gutter-md">
                    <div class="w-16 h-16 rounded-full bg-light-surface-container flex items-center justify-center text-biru-tua">
                        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">search_off</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-md">
                        <h2 class="font-title text-title-lg text-biru-tua">Berita tidak ditemukan</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Coba gunakan kata kunci lain atau pilih kategori yang berbeda untuk melihat hasil yang lebih banyak.</p>
                    </div>
                    <x-button :href="route('berita.index')" variant="navy" size="md">Tampilkan Semua Berita</x-button>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
