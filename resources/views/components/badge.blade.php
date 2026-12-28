@props([
    'variant' => 'status',
])

@php
    $variants = [
        'status' => 'bg-emas-muda text-on-emas-muda',
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'neutral' => 'bg-light-surface-container text-light-on-surface-variant border border-light-outline-variant',
        'navy' => 'bg-biru-tua text-on-biru-tua border border-emas/60',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'self-start inline-flex items-center px-gutter-md py-gutter-xs rounded-full font-label text-label-sm '.($variants[$variant] ?? $variants['status']),
]) }}>{{ $slot }}</span>
