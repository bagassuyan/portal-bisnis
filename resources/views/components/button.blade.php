@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-emas text-light-primary border border-emas hover:bg-light-secondary-container hover:border-light-secondary-container',
        'outline-light' => 'bg-transparent border border-light-on-primary-container text-on-biru-tua hover:bg-light-primary',
        'navy' => 'bg-biru-tua text-on-biru-tua border border-biru-tua hover:bg-light-primary',
        'outline' => 'bg-light-surface-container-lowest text-biru-tua border border-light-outline-variant hover:border-emas hover:text-light-secondary',
    ];

    $sizes = [
        'sm' => 'px-gutter-md py-gutter-sm font-label text-label-md',
        'md' => 'px-gutter-lg py-gutter-sm font-label text-label-lg',
    ];

    $classes = 'inline-flex items-center justify-center gap-gutter-sm min-h-[44px] rounded-DEFAULT transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas focus-visible:ring-offset-2 '
        .($variants[$variant] ?? $variants['primary']).' '
        .($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
