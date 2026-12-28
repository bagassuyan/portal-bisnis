@props([
    'title' => null,
    'metaDescription' => 'Portal resmi Sekolah Tinggi Bisnis Nusantara — pendidikan bisnis modern, inkubator bisnis mahasiswa, berita kampus, dan direktori produk startup.',
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ? $title.' — ' : '' }}Sekolah Tinggi Bisnis Nusantara</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-gutter-sm focus:left-gutter-sm focus:z-50 focus:px-gutter-md focus:py-gutter-sm focus:rounded-DEFAULT focus:bg-emas focus:text-light-primary focus:font-label focus:text-label-md">
        Lewati ke konten utama
    </a>
    <div class="min-h-screen flex flex-col">
        <x-site-header />

        <main id="konten-utama" class="flex-1">
            {{ $slot }}
        </main>

        <x-site-footer />
    </div>
</body>
</html>
