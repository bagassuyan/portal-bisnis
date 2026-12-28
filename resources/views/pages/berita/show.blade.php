@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;

    $postDate = Carbon::parse($post['published_at'])->locale('id');
@endphp

<x-layouts.public :title="$post['title']" :meta-description="$post['excerpt']">
    <x-page-hero
        :title="$post['title']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Berita', 'url' => route('berita.index')],
            ['label' => Str::limit($post['title'], 32)],
        ]">
        <x-badge variant="status">{{ $post['category'] }}</x-badge>
        <span class="font-mono text-mono-md text-light-on-primary-container tabular-nums">{{ $postDate->translatedFormat('d F Y') }}</span>
        <span class="hidden sm:inline text-emas" aria-hidden="true">&bull;</span>
        <span class="font-body text-body-sm text-light-on-primary-container">{{ $post['author'] }}</span>
    </x-page-hero>

    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <!-- Isi Artikel -->
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                <figure class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] ?? $post['title'] }}" class="w-full h-56 sm:h-80 lg:h-[400px] object-cover">
                    <figcaption class="px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface-variant border-t border-light-outline-variant">
                        {{ $post['image_alt'] ?? $post['title'] }}
                    </figcaption>
                </figure>

                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-xl flex flex-col gap-gutter-lg">
                    <p class="font-title text-title-lg text-biru-tua border-l-4 border-emas pl-gutter-md">
                        {{ $post['excerpt'] }}
                    </p>

                    <div class="rounded-md bg-emas-muda/50 border border-emas/40 p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-sm">
                        <h2 class="font-title text-title-lg text-biru-tua">Poin Utama</h2>
                        <ul class="flex flex-col gap-gutter-xs">
                            @foreach ($post['highlights'] as $point)
                                <li class="flex items-start gap-gutter-xs font-body text-body-md text-light-on-surface">
                                    <span class="material-symbols-outlined text-[20px] text-light-secondary shrink-0" aria-hidden="true">check_circle</span>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="isi-berita">
                        @foreach ($post['content'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="pt-gutter-lg border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-xs">
                            @foreach ($post['tags'] as $tag)
                                <a href="{{ route('berita.index', ['q' => $tag]) }}" class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-surface-container text-biru-tua font-label text-label-sm hover:bg-emas-muda transition-colors duration-state-change">
                                    #{{ $tag }}
                                </a>
                            @endforeach
                        </div>
                        <x-button :href="route('berita.index')" variant="outline" size="sm" class="w-full sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Berita</span>
                        </x-button>
                    </div>
                </div>
            </article>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg lg:sticky lg:top-28">
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-title-lg text-biru-tua">Berita Terbaru</h2>
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($latestPosts as $item)
                            <a href="{{ route('berita.show', $item['slug']) }}" class="group flex items-start gap-gutter-sm py-gutter-sm first:pt-0 last:pb-0">
                                <img src="{{ asset($item['image']) }}" alt="" loading="lazy" class="w-20 h-20 rounded-DEFAULT object-cover shrink-0 border border-light-outline-variant">
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-label text-label-sm text-light-secondary">{{ $item['category'] }}</span>
                                    <h3 class="font-title text-body-md font-semibold text-biru-tua group-hover:text-light-secondary transition-colors duration-state-change">{{ $item['title'] }}</h3>
                                    <time datetime="{{ $item['published_at'] }}" class="font-mono text-body-sm text-light-on-surface-variant">{{ Carbon::parse($item['published_at'])->locale('id')->translatedFormat('d M Y') }}</time>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-md bg-biru-tua text-on-biru-tua border border-emas p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
                    <span class="material-symbols-outlined text-[32px] text-emas" aria-hidden="true">rocket_launch</span>
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-headline text-title-lg text-emas">Lihat Produk Startup Binaan</h2>
                        <p class="font-body text-body-md text-light-on-primary-container">Kenali inovasi karya mahasiswa STBN yang lahir dari Inkubator Bisnis dan siap bermitra dengan Anda.</p>
                    </div>
                    <x-button :href="route('startup.index')" variant="primary" size="sm" class="w-full">
                        <span>Jelajahi Startup</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </x-button>
                </div>
            </aside>
        </div>

        <!-- Berita Terkait -->
        <div class="pt-gutter-xl mt-gutter-xl border-t border-light-outline-variant flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-sm">
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Berita Terkait</h2>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-biru-tua hover:text-light-secondary transition-colors duration-state-change">
                    <span>Lihat Semua Berita</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($related as $item)
                    <x-news-card :post="$item" />
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
