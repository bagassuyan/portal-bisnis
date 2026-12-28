@props([
    'startup',
])

@php
    $logoPath = $startup['logo'] ?? null;
    $logoUrl = $logoPath
        ? (str_starts_with($logoPath, 'images/') && is_file(public_path($logoPath))
            ? asset($logoPath)
            : Illuminate\Support\Facades\Storage::url($logoPath))
        : asset('images/favicon.svg');
@endphp

<article {{ $attributes->merge(['class' => 'h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col hover:border-emas transition-colors duration-state-change group']) }}>
    <div class="relative h-28 bg-biru-tua overflow-hidden shrink-0">
        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 400 120" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <circle cx="340" cy="10" r="85" fill="#C9972C" fill-opacity="0.13"/>
            <circle cx="60" cy="110" r="62" fill="#D7E3FF" fill-opacity="0.08"/>
            <line x1="0" y1="110" x2="400" y2="10" stroke="#C9972C" stroke-opacity="0.16" stroke-width="1.5"/>
        </svg>
        <span class="absolute top-gutter-md left-gutter-md right-gutter-md text-right font-mono text-body-sm text-light-on-primary-container">
            {{ $startup['sector'] }} &middot; {{ $startup['batch'] }}
        </span>
    </div>

    <div class="px-gutter-md sm:px-gutter-lg -mt-8 relative flex-1 flex flex-col">
        <div class="w-16 h-16 rounded-DEFAULT bg-white border border-emas p-2 shadow-sm mb-gutter-sm shrink-0">
            <img src="{{ $logoUrl }}" alt="Logo {{ $startup['name'] }}" loading="lazy" class="w-full h-full object-contain">
        </div>

        <div class="flex flex-col gap-gutter-sm flex-1">
            <h3 class="font-title text-title-lg text-biru-tua group-hover:text-light-secondary transition-colors duration-state-change">
                <a href="{{ route('startup.show', $startup['slug']) }}" class="focus-visible:outline-none focus-visible:underline">{{ $startup['name'] }}</a>
            </h3>

            <div>
                <x-stage-badge :stage="$startup['stage']" />
            </div>

            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ $startup['description'] }}
            </p>

            <p class="font-body text-body-sm text-light-on-surface-variant pt-gutter-xs">
                Pendiri: <span class="font-semibold text-biru-tua">{{ $startup['founder_name'] }}</span>
            </p>
        </div>

        <div class="pt-gutter-md mt-gutter-md border-t border-light-outline-variant">
            <x-button :href="route('startup.show', $startup['slug'])" variant="navy" size="sm" class="w-full">
                <span>Lihat Produk</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </x-button>
        </div>
    </div>
</article>
