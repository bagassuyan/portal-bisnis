@php
    use Illuminate\Support\Facades\Storage;

    $logoPath = $startup['logo'] ?? null;
    $logoUrl = $logoPath
        ? (str_starts_with($logoPath, 'images/') && is_file(public_path($logoPath))
            ? asset($logoPath)
            : Storage::url($logoPath))
        : asset('images/favicon.svg');

    $longDescription = $startup['long_description'] ?? null;
    $paragraphs = is_array($longDescription)
        ? $longDescription
        : preg_split('/\R\s*\R/', trim((string) $longDescription), -1, PREG_SPLIT_NO_EMPTY);
    if (! is_array($paragraphs) || $paragraphs === []) {
        $paragraphs = [$startup['description']];
    }

    $stats = is_array($startup['stats'] ?? null) ? $startup['stats'] : [];
    $highlights = is_array($startup['highlights'] ?? null) ? $startup['highlights'] : [];
    $programName = ($startup->studyProgram ?? null)?->name ?? ($startup['study_program'] ?? '—');
@endphp

<x-layouts.public :title="$startup['name']" :meta-description="$startup['description']">
    <!-- Header Profil Startup -->
    <section class="bg-biru-tua text-on-biru-tua border-b border-emas">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-gutter-xl lg:py-14 flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
                    <li><a href="{{ route('beranda') }}" class="hover:text-emas transition-colors duration-state-change">Beranda</a></li>
                    <li aria-hidden="true" class="flex items-center text-emas"><span class="material-symbols-outlined text-[14px]">chevron_right</span></li>
                    <li><a href="{{ route('startup.index') }}" class="hover:text-emas transition-colors duration-state-change">Daftar Startup</a></li>
                    <li aria-hidden="true" class="flex items-center text-emas"><span class="material-symbols-outlined text-[14px]">chevron_right</span></li>
                    <li><span aria-current="page" class="text-emas font-semibold">{{ $startup['name'] }}</span></li>
                </ol>
            </nav>

            <div class="flex flex-col md:flex-row items-start gap-gutter-lg">
                <div class="w-20 h-20 sm:w-28 sm:h-28 shrink-0 rounded-lg bg-white border-2 border-emas p-gutter-sm shadow-md">
                    <img src="{{ $logoUrl }}" alt="Logo {{ $startup['name'] }}" class="w-full h-full object-contain">
                </div>

                <div class="flex flex-col gap-gutter-sm flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <x-stage-badge :stage="$startup['stage']" />
                        <span class="font-mono text-mono-md text-light-on-primary-container">{{ $startup['sector'] }} &middot; {{ $startup['batch'] }}</span>
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile md:text-display-lg text-on-biru-tua text-balance">{{ $startup['name'] }}</h1>
                    <p class="font-body text-body-lg text-light-on-primary-container max-w-3xl text-pretty">{{ $startup['description'] }}</p>

                    <div class="flex flex-col sm:flex-row flex-wrap gap-gutter-md pt-gutter-sm">
                        <x-button href="#produk" variant="primary" size="md" class="w-full sm:w-auto">
                            <span>Lihat Produk</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_downward</span>
                        </x-button>
                        @if ($startup['email'])
                            <x-button :href="'mailto:'.$startup['email']" variant="outline-light" size="md" class="w-full sm:w-auto">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                                <span>Hubungi Startup</span>
                            </x-button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Startup -->
    @if (count($stats) > 0)
        <section class="bg-light-surface-container-low border-b border-light-outline-variant" aria-label="Statistik startup">
            <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-gutter-xl grid grid-cols-1 sm:grid-cols-3 gap-gutter-md sm:gap-gutter-lg items-stretch">
                @foreach ($stats as $stat)
                    <article class="h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface-variant">{{ $stat['label'] }}</span>
                        <p class="font-headline text-headline-lg text-biru-tua tabular-nums">{{ $stat['value'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Konten Utama & Sidebar -->
    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-xl min-w-0">
                <!-- Tentang Startup -->
                <article class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-xl flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm sm:text-headline-md text-biru-tua">Tentang {{ $startup['name'] }}</h2>
                    <div class="isi-berita">
                        @foreach ($paragraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    @if (count($highlights) > 0)
                        <div class="pt-gutter-md mt-gutter-xs border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                            <h3 class="font-title text-title-lg text-biru-tua">Sorotan &amp; Keunggulan</h3>
                            <ul class="flex flex-col gap-gutter-xs">
                                @foreach ($highlights as $highlight)
                                    <li class="flex items-start gap-gutter-xs font-body text-body-md text-light-on-surface">
                                        <span class="material-symbols-outlined text-[20px] text-success shrink-0" aria-hidden="true">check_circle</span>
                                        <span>{{ $highlight }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </article>

                <!-- Daftar Produk Startup -->
                <section id="produk" class="flex flex-col gap-gutter-lg scroll-mt-28" aria-labelledby="judul-produk">
                    <div class="flex flex-wrap items-end justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 id="judul-produk" class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Produk &amp; Layanan</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant">Produk unggulan yang dikembangkan oleh tim {{ $startup['name'] }}.</p>
                        </div>
                        <x-badge variant="status">{{ $products->count() }} Produk</x-badge>
                    </div>

                    @if ($products->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg items-stretch">
                            @foreach ($products as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                            Produk untuk startup ini akan segera dipublikasikan.
                        </div>
                    @endif
                </section>
            </div>

            <!-- Sidebar Profil -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg lg:sticky lg:top-28">
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-title-lg text-biru-tua">Profil Singkat</h2>
                    <dl class="flex flex-col divide-y divide-light-outline-variant text-body-md">
                        <div class="py-gutter-sm first:pt-0 flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Pendiri</dt>
                            <dd class="font-title text-title-md text-biru-tua">{{ $startup['founder_name'] }}</dd>
                        </div>
                        <div class="py-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Program Studi</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ $programName }}</dd>
                        </div>
                        <div class="py-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Tahap Inkubasi</dt>
                            <dd><x-stage-badge :stage="$startup['stage']" /></dd>
                        </div>
                        <div class="py-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Sektor &amp; Batch</dt>
                            <dd class="font-mono text-mono-md text-biru-tua">{{ $startup['sector'] }} &middot; {{ $startup['batch'] }}</dd>
                        </div>
                        <div class="py-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Email</dt>
                            <dd class="font-body text-body-sm text-biru-tua font-semibold break-all">
                                @if ($startup['email'])
                                    <a href="mailto:{{ $startup['email'] }}" class="hover:text-light-secondary">{{ $startup['email'] }}</a>
                                @else
                                    —
                                @endif
                            </dd>
                        </div>
                        <div class="pt-gutter-sm flex flex-col gap-gutter-xs">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Telepon</dt>
                            <dd class="font-mono text-mono-md text-biru-tua">{{ $startup['phone'] ?? '—' }}</dd>
                        </div>
                    </dl>
                    @if ($startup['email'])
                        <x-button :href="'mailto:'.$startup['email']" variant="navy" size="sm" class="w-full">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">handshake</span>
                            <span>Ajukan Kemitraan</span>
                        </x-button>
                    @endif
                </div>

                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <h2 class="font-headline text-title-lg text-biru-tua">Startup Lainnya</h2>
                        <a href="{{ route('startup.index') }}" class="font-label text-label-md text-biru-tua hover:text-light-secondary">Semua</a>
                    </div>
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($otherStartups as $other)
                            @php
                                $otherLogo = $other['logo'] ?? null;
                                $otherLogoUrl = $otherLogo
                                    ? (str_starts_with($otherLogo, 'images/') && is_file(public_path($otherLogo))
                                        ? asset($otherLogo)
                                        : Storage::url($otherLogo))
                                    : asset('images/favicon.svg');
                            @endphp
                            <a href="{{ route('startup.show', $other['slug']) }}" class="group flex items-center gap-gutter-sm py-gutter-sm first:pt-0 last:pb-0">
                                <div class="w-12 h-12 rounded-DEFAULT bg-white border border-emas p-1.5 shrink-0">
                                    <img src="{{ $otherLogoUrl }}" alt="" loading="lazy" class="w-full h-full object-contain">
                                </div>
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <h3 class="font-title text-title-md text-biru-tua group-hover:text-light-secondary transition-colors duration-state-change">{{ $other['name'] }}</h3>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $other['stage'] }} &middot; {{ $other['sector'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
