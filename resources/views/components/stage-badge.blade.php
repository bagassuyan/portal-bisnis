@props([
    'stage',
    'class' => '',
])

@php
    $variants = [
        'Pra-Inkubasi' => 'neutral',
        'Inkubasi' => 'navy',
        'Pendanaan Awal' => 'success',
        'Siap Ekspor' => 'status',
    ];
@endphp

<x-badge :variant="$variants[$stage] ?? 'status'" :class="$class">
    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-75 mr-1.5" aria-hidden="true"></span>{{ $stage }}
</x-badge>
