@props([
    'product',
    'startup' => null,
])

@php
    $imagePath = $product['image'] ?? null;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
            ? asset($imagePath)
            : Illuminate\Support\Facades\Storage::url($imagePath))
        : asset('images/favicon.svg');
@endphp

<article {{ $attributes->merge(['class' => 'h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col hover:border-emas transition-colors duration-state-change group']) }}>
    <div class="overflow-hidden bg-light-surface-container shrink-0">
        <img src="{{ $imageUrl }}"
             alt="{{ $product['name'] }}"
             loading="lazy"
             class="w-full h-44 sm:h-48 object-cover group-hover:scale-[1.03] transition-transform duration-surface-enter">
    </div>

    <div class="p-gutter-md sm:p-gutter-lg flex-1 flex flex-col gap-gutter-sm">
        <p class="font-mono text-body-sm text-light-on-surface-variant truncate" title="{{ $product['slug'] }}">{{ $product['slug'] }}</p>

        <h3 class="font-title text-title-lg text-biru-tua group-hover:text-light-secondary transition-colors duration-state-change">
            <a href="{{ route('produk.show', $product['slug']) }}" class="focus-visible:outline-none focus-visible:underline">{{ $product['name'] }}</a>
        </h3>

        <p class="font-headline text-headline-sm text-biru-tua tabular-nums">
            Rp {{ number_format($product['price'], 0, ',', '.') }}<span class="font-body text-body-sm text-light-on-surface-variant">{{ $product['unit'] ?? '' }}</span>
        </p>

        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $product['description'] }}</p>

        @if ($startup)
            <div class="mt-auto pt-gutter-md border-t border-light-outline-variant flex flex-col gap-gutter-xs">
                <span class="font-body text-body-sm text-light-on-surface-variant">
                    Produk dari <span class="font-semibold text-biru-tua">{{ $startup['name'] }}</span>
                </span>
                <a href="{{ route('startup.show', $startup['slug']) }}#produk" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-biru-tua hover:text-light-secondary transition-colors duration-state-change">
                    Lihat Detail Startup
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        @else
            <div class="mt-auto pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-biru-tua inline-flex items-center gap-gutter-xs">
                    <span class="material-symbols-outlined text-[18px] text-success" aria-hidden="true">verified</span>
                    Produk Binaan STBN
                </span>
            </div>
        @endif
    </div>
</article>
