<x-layouts.public title="Beranda" meta-description="Sekolah Tinggi Bisnis Nusantara — pendidikan bisnis modern, inkubator startup mahasiswa, berita kampus, program studi, dan produk inovasi binaan.">
    <!-- Hero Section -->
    <section class="bg-biru-tua text-on-biru-tua border-b border-emas">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <x-badge variant="status">Akreditasi Unggul &bull; Penerimaan Mahasiswa 2026</x-badge>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-biru-tua text-balance">
                    {{ $site['hero_title'] }}
                </h1>
                <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                    {{ $site['hero_subtitle'] }}
                </p>
                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-md pt-gutter-sm">
                    <x-button :href="route('startup.index')" variant="primary" size="md" class="w-full sm:w-auto">
                        <span>Jelajahi Startup Binaan</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </x-button>
                    <x-button :href="route('berita.index')" variant="outline-light" size="md" class="w-full sm:w-auto">
                        Baca Berita Kampus
                    </x-button>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-lg overflow-hidden border border-emas bg-light-primary-container">
                    <img src="{{ asset('images/hero-kampus.svg') }}"
                         alt="Atrium Kampus Sekolah Tinggi Bisnis Nusantara dengan mahasiswa berdiskusi"
                         fetchpriority="high"
                         class="w-full h-64 sm:h-80 lg:h-[360px] object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Metrik Dampak Kampus -->
    <section class="bg-light-surface-container-low border-b border-light-outline-variant" aria-label="Metrik dampak kampus">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-gutter-xl grid grid-cols-2 lg:grid-cols-4 gap-gutter-md sm:gap-gutter-lg items-stretch">
            @foreach ($stats as $stat)
                <article class="h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface-variant">{{ $stat['label'] }}</span>
                    <p class="font-headline text-headline-md sm:text-headline-lg text-biru-tua tabular-nums">{{ $stat['value'] }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['note'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Sambutan & Visi-Misi -->
    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
        <div class="flex flex-col gap-gutter-xs max-w-3xl">
            <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Pimpinan &amp; Arah Kampus</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Sambutan, Visi, dan Misi</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Komitmen kami menghadirkan pendidikan bisnis yang dekat dengan dunia usaha dan penciptaan nilai.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <article class="lg:col-span-7 rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col sm:flex-row gap-gutter-lg items-start">
                <img src="{{ asset($sambutan['image']) }}"
                     alt="Potret {{ $sambutan['name'] }}"
                     loading="lazy"
                     class="w-full sm:w-32 lg:w-36 h-48 sm:h-40 lg:h-44 shrink-0 rounded-DEFAULT object-cover object-top border border-emas">
                <div class="flex flex-col gap-gutter-sm">
                    <x-badge variant="neutral">Sambutan Ketua</x-badge>
                    <blockquote class="font-headline text-title-lg text-biru-tua italic">
                        &ldquo;{{ $sambutan['quote'] }}&rdquo;
                    </blockquote>
                    @if (filled($sambutan['paragraphs']))
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            {{ $sambutan['paragraphs'][0] }}
                        </p>
                    @endif
                    <div class="pt-gutter-xs border-t border-light-outline-variant">
                        <p class="font-title text-title-md text-biru-tua">{{ $sambutan['name'] }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $sambutan['role'] }}</p>
                    </div>
                </div>
            </article>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <article class="rounded-md bg-biru-tua text-on-biru-tua border border-emas p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-xs">
                    <div class="flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-[20px] text-emas" aria-hidden="true">visibility</span>
                        <h3 class="font-label text-label-lg text-emas">Visi Kami</h3>
                    </div>
                    <p class="font-body text-body-md text-light-on-primary-container text-pretty">{{ $visionMission['vision'] }}</p>
                </article>

                <article class="flex-1 rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-sm">
                    <div class="flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-[20px] text-light-secondary" aria-hidden="true">flag</span>
                        <h3 class="font-label text-label-lg text-biru-tua">Misi Utama</h3>
                    </div>
                    <ul class="flex flex-col gap-gutter-xs">
                        @foreach ($visionMission['missions'] as $mission)
                            <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface">
                                <span class="material-symbols-outlined text-[18px] text-success shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span>{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- Program Studi -->
    <section class="bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs max-w-3xl">
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Akademik</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Program Studi Unggulan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Kurikulum terintegrasi dengan praktik bisnis nyata, analitik digital, dan kewirausahaan terbimbing.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($studyPrograms as $program)
                    <article class="h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md hover:border-emas transition-colors duration-state-change">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <div class="w-12 h-12 rounded-DEFAULT bg-biru-tua text-emas flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $program->icon ?: 'school' }}</span>
                            </div>
                            @if ($program->duration)
                                <span class="font-mono text-body-sm text-light-on-surface-variant">{{ $program->duration }}</span>
                            @endif
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            @if ($program->degree)
                                <p class="font-label text-label-md text-light-secondary">{{ $program->degree }}</p>
                            @endif
                            <h3 class="font-headline text-headline-sm text-biru-tua">{{ $program->name }}</h3>
                        </div>
                        @if ($program->description)
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                        @endif
                        @if ($program->degree || $program->duration)
                            <div class="mt-auto pt-gutter-sm border-t border-light-outline-variant flex flex-wrap gap-gutter-xs">
                                @if ($program->degree)
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container text-biru-tua font-label text-label-sm">{{ $program->degree }}</span>
                                @endif
                                @if ($program->duration)
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container text-biru-tua font-label text-label-sm">{{ $program->duration }}</span>
                                @endif
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada program studi yang ditampilkan.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Fasilitas Kampus -->
    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
        <div class="flex flex-col gap-gutter-xs max-w-3xl">
            <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Lingkungan Belajar</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Fasilitas Penunjang Bisnis</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Ruang dan perangkat lengkap untuk belajar, bereksperimen, serta membesarkan startup Anda di kampus.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @forelse ($facilities as $facility)
                <article class="h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex items-start gap-gutter-md hover:border-emas transition-colors duration-state-change">
                    <div class="w-12 h-12 rounded-DEFAULT bg-emas-muda text-on-emas-muda border border-emas/40 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $facility->icon ?: 'apartment' }}</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <h3 class="font-title text-title-lg text-biru-tua">{{ $facility->name }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                    </div>
                </article>
            @empty
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada fasilitas yang ditampilkan.</p>
            @endforelse
        </div>
    </section>

    <!-- Berita & Agenda Kampus -->
    <section class="bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Berita &amp; Agenda Kampus</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Kabar terbaru kegiatan akademik, seminar bisnis, dan capaian mahasiswa STBN.</p>
                </div>
                <a href="{{ route('berita.index') }}" class="self-start sm:self-auto inline-flex items-center gap-gutter-xs font-label text-label-lg text-biru-tua hover:text-light-secondary transition-colors duration-state-change py-gutter-xs">
                    <span>Lihat Semua Berita</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>
            @else
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita yang diterbitkan.</p>
            @endif
        </div>
    </section>

    <!-- Pengumuman -->
    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-4 flex flex-col gap-gutter-md">
            <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Informasi Resmi</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Pengumuman Kampus</h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Informasi penting seputar penerimaan mahasiswa baru, seleksi inkubator, beasiswa, dan agenda akademik resmi.</p>
            <a href="{{ route('pengumuman.index') }}" class="self-start inline-flex items-center gap-gutter-xs font-label text-label-lg text-biru-tua hover:text-light-secondary transition-colors duration-state-change py-gutter-xs">
                <span>Lihat Semua Pengumuman</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
            @if ($announcements->isNotEmpty())
                <div class="rounded-md bg-emas-muda border border-emas/40 p-gutter-md flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-[22px] text-on-emas-muda shrink-0" aria-hidden="true">campaign</span>
                    <p class="font-body text-body-sm text-on-emas-muda">
                        <a href="{{ route('pengumuman.show', $announcements->first()->slug) }}" class="hover:underline">{{ $announcements->first()->summary }}</a>
                    </p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
            @forelse ($announcements as $announcement)
                <article class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col sm:flex-row items-start gap-gutter-md hover:border-emas transition-colors duration-state-change">
                    @php $date = $announcement->published_at; @endphp
                    <div class="w-16 h-16 rounded-DEFAULT bg-emas-muda text-on-emas-muda flex flex-col items-center justify-center shrink-0">
                        @if ($date)
                            <span class="font-headline text-title-lg leading-none tabular-nums">{{ $date->format('d') }}</span>
                            <span class="font-label text-label-sm mt-1">{{ $date->locale('id')->translatedFormat('M') }}</span>
                        @else
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">campaign</span>
                        @endif
                    </div>
                    <div class="flex flex-col gap-gutter-xs min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-secondary">{{ $announcement->category }}</span>
                            @if ($date)
                                <time datetime="{{ $date->toIso8601String() }}" class="font-mono text-body-sm text-light-on-surface-variant">{{ $date->locale('id')->translatedFormat('d F Y') }}</time>
                            @endif
                        </div>
                        <h3 class="font-title text-title-lg text-biru-tua">
                            <a href="{{ route('pengumuman.show', $announcement->slug) }}" class="hover:text-light-secondary transition-colors duration-state-change">{{ $announcement->title }}</a>
                        </h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $announcement->summary }}</p>
                    </div>
                </article>
            @empty
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman yang diterbitkan.</p>
            @endforelse
        </div>
    </section>

    <!-- Startup Binaan Unggulan -->
    <section class="bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Startup Binaan Unggulan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Inovasi produk karya mahasiswa dan alumni yang siap bermitra serta bertumbuh.</p>
                </div>
                <a href="{{ route('startup.index') }}" class="self-start sm:self-auto inline-flex items-center gap-gutter-xs font-label text-label-lg text-biru-tua hover:text-light-secondary transition-colors duration-state-change py-gutter-xs">
                    <span>Direktori Lengkap</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($startups->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($startups as $startup)
                        <x-startup-card :startup="$startup" />
                    @endforeach
                </div>
            @else
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada startup publik yang ditampilkan.</p>
            @endif
        </div>
    </section>

    <!-- Produk Unggulan -->
    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Produk Unggulan Binaan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Aneka produk digital, layanan bisnis, dan produk kreatif siap pakai hasil karya startup STBN.</p>
            </div>
            <a href="{{ route('produk.index') }}" class="self-start sm:self-auto inline-flex items-center gap-gutter-xs font-label text-label-lg text-biru-tua hover:text-light-secondary transition-colors duration-state-change py-gutter-xs">
                <span>Lihat Semua Produk</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($products as $product)
                    <x-product-card :product="$product" :startup="$product->startup" />
                @endforeach
            </div>
        @else
            <p class="font-body text-body-md text-light-on-surface-variant">Belum ada produk publik yang ditampilkan.</p>
        @endif
    </section>
</x-layouts.public>
