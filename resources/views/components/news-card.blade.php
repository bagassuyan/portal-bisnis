@props([
    'post',
])

<a href="{{ route('berita.show', $post['slug']) }}"
   {{ $attributes->merge(['class' => 'group h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col hover:border-emas transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas']) }}>
    <div class="overflow-hidden bg-light-surface-container shrink-0">
        <img src="{{ asset($post['image']) }}"
             alt="{{ $post['image_alt'] ?? $post['title'] }}"
             loading="lazy"
             class="w-full h-48 object-cover group-hover:scale-[1.03] transition-transform duration-surface-enter">
    </div>
    <div class="p-gutter-md sm:p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <x-badge variant="status">{{ $post['category'] }}</x-badge>
                <time datetime="{{ $post['published_at'] }}" class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                    {{ \Carbon\Carbon::parse($post['published_at'])->locale('id')->translatedFormat('d M Y') }}
                </time>
            </div>
            <h3 class="font-title text-title-lg text-biru-tua group-hover:text-light-secondary transition-colors duration-state-change">
                {{ $post['title'] }}
            </h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ $post['excerpt'] }}
            </p>
        </div>
        <span class="font-label text-label-md text-biru-tua inline-flex items-center gap-gutter-xs">
            Baca Selengkapnya
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
        </span>
    </div>
</a>
