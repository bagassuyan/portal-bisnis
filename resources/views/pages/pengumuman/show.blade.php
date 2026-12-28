@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imagePath = $announcement->image;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
            ? asset($imagePath)
            : Storage::url($imagePath))
        : null;

    $bodyText = filled($announcement->content) ? $announcement->content : $announcement->summary;
    $paragraphs = preg_split('/\R+/', trim((string) $bodyText), -1, PREG_SPLIT_NO_EMPTY);
@endphp

<x-layouts.public :title="$announcement->title" :meta-description="$announcement->summary">
    <x-page-hero
        :title="$announcement->title"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Pengumuman', 'url' => route('pengumuman.index')],
            ['label' => Str::limit($announcement->title, 32)],
        ]">
        <x-badge variant="status">{{ $announcement->category }}</x-badge>
        @if ($announcement->published_at)
            <span class="font-mono text-mono-md text-light-on-primary-container tabular-nums">{{ $announcement->published_at->locale('id')->translatedFormat('d F Y') }}</span>
        @endif
        @if ($announcement->author)
            <span class="hidden sm:inline text-emas" aria-hidden="true">&bull;</span>
            <span class="font-body text-body-sm text-light-on-primary-container">{{ $announcement->author->name }}</span>
        @endif
    </x-page-hero>

    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                @if ($imageUrl)
                    <figure class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                        <img src="{{ $imageUrl }}" alt="{{ $announcement->image_alt ?: $announcement->title }}" class="w-full h-56 sm:h-80 object-cover">
                        <figcaption class="px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface-variant border-t border-light-outline-variant">
                            {{ $announcement->image_alt ?: $announcement->title }}
                        </figcaption>
                    </figure>
                @endif

                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-xl flex flex-col gap-gutter-lg">
                    <p class="font-title text-title-lg text-biru-tua border-l-4 border-emas pl-gutter-md">
                        {{ $announcement->summary }}
                    </p>

                    <div class="isi-berita">
                        @foreach ($paragraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="pt-gutter-lg border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-end gap-gutter-md">
                        <x-button :href="route('pengumuman.index')" variant="outline" size="sm" class="w-full sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Pengumuman</span>
                        </x-button>
                    </div>
                </div>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg lg:sticky lg:top-28">
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-title-lg text-biru-tua">Pengumuman Lainnya</h2>
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @forelse ($otherAnnouncements as $item)
                            <a href="{{ route('pengumuman.show', $item->slug) }}" class="group flex flex-col gap-gutter-xs py-gutter-sm first:pt-0 last:pb-0">
                                <span class="font-label text-label-sm text-light-secondary">{{ $item->category }}</span>
                                <h3 class="font-title text-body-md font-semibold text-biru-tua group-hover:text-light-secondary transition-colors duration-state-change">{{ $item->title }}</h3>
                                @if ($item->published_at)
                                    <time datetime="{{ $item->published_at->toIso8601String() }}" class="font-mono text-body-sm text-light-on-surface-variant">{{ $item->published_at->locale('id')->translatedFormat('d M Y') }}</time>
                                @endif
                            </a>
                        @empty
                            <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada pengumuman lain.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
