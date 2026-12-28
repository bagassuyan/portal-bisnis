<x-layouts.public title="Daftar Startup" meta-description="Direktori startup binaan Sekolah Tinggi Bisnis Nusantara lengkap dengan tahap inkubasi, profil pendiri, dan produk inovasinya.">
    <x-page-hero
        title="Direktori Startup Binaan"
        subtitle="Inovasi produk karya mahasiswa dan alumni STBN dari tahap ide hingga siap ekspor, lengkap dengan katalog produknya."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Daftar Startup'],
        ]">
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-emas">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">rocket_launch</span>
            {{ $totalPublished }} Startup Publik
        </span>
        <span class="font-body text-body-sm text-light-on-primary-container">Pra-Inkubasi &bull; Inkubasi &bull; Pendanaan Awal &bull; Siap Ekspor</span>
    </x-page-hero>

    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
        <!-- Filter & Pencarian -->
        <div class="flex flex-col gap-gutter-md">
            <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg">
                <form action="{{ route('startup.index') }}" method="GET" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
                    <div class="lg:col-span-5 flex flex-col gap-gutter-xs">
                        <label for="q" class="font-label text-label-md text-biru-tua">Cari Startup atau Produk</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-gutter-sm top-1/2 -translate-y-1/2 text-light-on-surface-variant text-[20px]" aria-hidden="true">search</span>
                            <input type="text"
                                   id="q"
                                   name="q"
                                   value="{{ old('q', request('q')) }}"
                                   maxlength="100"
                                   placeholder="Nama startup, pendiri, atau sektor..."
                                   class="w-full min-h-[44px] pl-10 pr-gutter-md py-gutter-sm rounded-DEFAULT border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface placeholder:text-light-outline focus:border-emas focus:ring-emas">
                        </div>
                    </div>

                    <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
                        <label for="tahap" class="font-label text-label-md text-biru-tua">Tahap Inkubasi</label>
                        <select id="tahap"
                                name="tahap"
                                class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded-DEFAULT border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface focus:border-emas focus:ring-emas">
                            <option value="">Semua Tahap</option>
                            @foreach ($stages as $stage)
                                <option value="{{ $stage }}" @selected(old('tahap', request('tahap')) === $stage)>{{ $stage }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-4 flex flex-row items-center gap-gutter-sm">
                        <x-button type="submit" variant="primary" size="md" class="flex-1">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                            <span>Cari</span>
                        </x-button>
                        @if (request()->filled('q') || request()->filled('tahap'))
                            <x-button :href="route('startup.index')" variant="outline" size="md">Reset</x-button>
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

            <!-- Pil Tahap Inkubasi -->
            <div class="flex flex-wrap items-center gap-gutter-xs" aria-label="Filter tahap inkubasi">
                <a href="{{ route('startup.index', array_filter(['q' => request('q')])) }}"
                   class="px-gutter-md py-gutter-xs min-h-[36px] inline-flex items-center rounded-full font-label text-label-md border transition-colors duration-state-change {{ ! request()->filled('tahap') ? 'bg-biru-tua text-on-biru-tua border-biru-tua' : 'bg-light-surface-container-lowest text-biru-tua border-light-outline-variant hover:border-emas' }}">
                    Semua Tahap
                </a>
                @foreach ($stages as $stage)
                    <a href="{{ route('startup.index', array_filter(['tahap' => $stage, 'q' => request('q')])) }}"
                       class="px-gutter-md py-gutter-xs min-h-[36px] inline-flex items-center rounded-full font-label text-label-md border transition-colors duration-state-change {{ request('tahap') === $stage ? 'bg-biru-tua text-on-biru-tua border-biru-tua' : 'bg-light-surface-container-lowest text-biru-tua border-light-outline-variant hover:border-emas' }}">
                        {{ $stage }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Daftar Kartu Startup -->
        <div class="flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan <span class="font-semibold text-biru-tua">{{ $startups->firstItem() ?? 0 }}&ndash;{{ $startups->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-biru-tua">{{ $startups->total() }}</span> startup binaan
                    @if (request()->filled('tahap'))
                        tahap <span class="font-semibold text-biru-tua">{{ request('tahap') }}</span>
                    @endif
                </p>
            </div>

            @if ($startups->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($startups as $startup)
                        <x-startup-card :startup="$startup" />
                    @endforeach
                </div>

                <div class="pt-gutter-sm flex justify-center overflow-x-auto">
                    {{ $startups->links() }}
                </div>
            @else
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl flex flex-col items-center text-center gap-gutter-md">
                    <div class="w-16 h-16 rounded-full bg-light-surface-container flex items-center justify-center text-biru-tua">
                        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">travel_explore</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-md">
                        <h2 class="font-title text-title-lg text-biru-tua">Startup tidak ditemukan</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada startup yang cocok dengan kata kunci atau tahap inkubasi pilihan Anda.</p>
                    </div>
                    <x-button :href="route('startup.index')" variant="navy" size="md">Tampilkan Semua Startup</x-button>
                </div>
            @endif
        </div>

        <!-- Banner Kemitraan Inkubator -->
        <div class="rounded-md bg-biru-tua text-on-biru-tua border border-emas p-gutter-md sm:p-gutter-lg lg:p-gutter-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <span class="font-label text-label-md text-emas">Pendaftaran Inkubator Batch VI</span>
                <h2 class="font-headline text-headline-sm text-on-biru-tua">Punya ide bisnis dan ingin startup Anda tampil di direktori ini?</h2>
                <p class="font-body text-body-md text-light-on-primary-container">Ikuti seleksi Inkubator Bisnis Mahasiswa STBN dan dapatkan mentoring, ruang kerja, serta akses jaringan investor.</p>
            </div>
            <x-button :href="'mailto:inkubator@stbn.ac.id?subject=Pendaftaran%20Inkubator%20Batch%20VI'" variant="primary" size="md" class="w-full sm:w-auto shrink-0">
                <span>Daftar via Email</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
            </x-button>
        </div>
    </section>
</x-layouts.public>
