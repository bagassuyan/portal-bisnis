@props([
    'title' => null,
    'active' => null,
])

@php
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'adminOnly' => true],
        ['label' => 'Berita', 'route' => 'admin.posts.index', 'icon' => 'article', 'adminOnly' => false],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'campaign', 'adminOnly' => false],
        ['label' => 'Startup', 'route' => 'admin.startups.index', 'icon' => 'rocket_launch', 'adminOnly' => true],
        ['label' => 'Produk', 'route' => 'admin.products.index', 'icon' => 'inventory_2', 'adminOnly' => true],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'icon' => 'school', 'adminOnly' => true],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'apartment', 'adminOnly' => true],
        ['label' => 'Pengaturan Situs', 'route' => 'admin.settings.index', 'icon' => 'settings', 'adminOnly' => true],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'group', 'adminOnly' => true],
    ];

    $user = auth()->user();
    $visibleNavItems = array_values(array_filter(
        $navItems,
        fn (array $item): bool => ! $item['adminOnly'] || $user->isAdmin()
    ));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ? $title.' — ' : '' }}Panel Portal — Sekolah Tinggi Bisnis Nusantara</title>
    <meta name="description" content="Panel administrasi portal Sekolah Tinggi Bisnis Nusantara.">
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
    <div class="min-h-screen flex flex-col lg:flex-row" x-data="{ navOpen: false }" @keydown.escape.window="navOpen = false">
        <aside class="lg:w-64 lg:shrink-0 bg-biru-tua text-on-biru-tua border-b lg:border-b-0 lg:border-r border-emas">
            <div class="min-h-16 lg:h-20 px-gutter-md lg:px-gutter-lg flex items-center justify-between gap-gutter-sm">
                <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('admin.posts.index') }}" class="flex items-center gap-gutter-sm min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas rounded-DEFAULT">
                    <div class="w-10 h-10 shrink-0 rounded-DEFAULT bg-emas text-light-primary flex items-center justify-center font-headline text-title-lg" aria-hidden="true">S</div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md leading-tight">Portal STBN</span>
                        <span class="font-body text-body-sm text-light-on-primary-container leading-tight">Panel Internal</span>
                    </div>
                </a>
                <button type="button"
                        class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-DEFAULT border border-emas/60 hover:bg-light-primary"
                        @click="navOpen = ! navOpen"
                        :aria-expanded="navOpen.toString()"
                        aria-controls="panel-navigasi"
                        aria-label="Buka atau tutup navigasi panel">
                    <span class="material-symbols-outlined text-[24px]" x-show="! navOpen" aria-hidden="true">menu</span>
                    <span class="material-symbols-outlined text-[24px]" x-show="navOpen" x-cloak aria-hidden="true">close</span>
                </button>
            </div>

            <nav id="panel-navigasi"
                 x-show="navOpen"
                 x-cloak
                 class="lg:!block border-t lg:border-t-0 border-emas/40 px-gutter-md lg:px-gutter-sm py-gutter-md lg:py-gutter-lg"
                 aria-label="Navigasi panel">
                <ul class="flex flex-col gap-gutter-xs">
                    @foreach ($visibleNavItems as $item)
                        <li>
                            <a href="{{ route($item['route']) }}"
                               @if ($active === $item['route']) aria-current="page" @endif
                               @click="navOpen = false"
                               class="flex items-center gap-gutter-md min-h-[44px] px-gutter-md rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change {{ $active === $item['route'] ? 'bg-emas text-light-primary' : 'text-on-biru-tua hover:bg-light-primary hover:text-emas' }}">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-light-surface-container-lowest border-b border-light-outline-variant">
                <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg min-h-16 flex flex-wrap items-center justify-between gap-gutter-sm">
                    <div class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-light-on-surface-variant">Panel Internal</span>
                        <span class="font-title text-title-md text-biru-tua truncate">{{ $title ?? 'Portal STBN' }}</span>
                    </div>
                    <div class="flex items-center gap-gutter-sm sm:gap-gutter-md">
                        <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-emas-muda text-on-emas-muda font-label text-label-sm uppercase">
                            {{ $user->role }}
                        </span>
                        <span class="font-body text-body-sm sm:text-body-md text-light-on-surface-variant truncate max-w-[140px] sm:max-w-none">{{ $user->name }}</span>
                        <a href="{{ route('beranda') }}" class="inline-flex items-center min-h-[44px] px-gutter-sm font-label text-label-md text-biru-tua hover:text-light-secondary">
                            Lihat Situs
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs min-h-[44px] px-gutter-md rounded-DEFAULT border border-light-outline-variant font-label text-label-md text-biru-tua hover:border-emas hover:text-light-secondary transition-colors duration-state-change">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 max-w-[1248px] w-full mx-auto px-gutter-md sm:px-gutter-lg py-gutter-xl lg:py-section flex flex-col gap-gutter-xl">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
