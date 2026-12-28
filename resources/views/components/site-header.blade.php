@props([
    'settings' => null,
    'siteName' => 'Sekolah Tinggi Bisnis Nusantara',
    'siteTagline' => 'Portal Akademik & Inkubator Startup',
])

@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('beranda'), 'active' => request()->routeIs('beranda')],
        ['label' => 'Berita', 'url' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
        ['label' => 'Pengumuman', 'url' => route('pengumuman.index'), 'active' => request()->routeIs('pengumuman.*')],
        ['label' => 'Daftar Startup', 'url' => route('startup.index'), 'active' => request()->routeIs('startup.*')],
        ['label' => 'Produk', 'url' => route('produk.index'), 'active' => request()->routeIs('produk.*')],
    ];
@endphp

<header class="sticky top-0 z-40 bg-biru-tua text-on-biru-tua border-b border-emas" x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false" @click.outside="mobileOpen = false">
    <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg min-h-20 py-gutter-sm lg:py-0 lg:h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
        <a href="{{ route('beranda') }}" class="flex items-center gap-gutter-sm sm:gap-gutter-md min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas rounded-DEFAULT">
            <div class="w-10 h-10 shrink-0 rounded-DEFAULT bg-emas text-light-primary flex items-center justify-center font-headline text-title-lg" aria-hidden="true">S</div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-[13px] sm:text-title-md text-on-biru-tua leading-tight">{{ $siteName }}</span>
                <span class="font-body text-[10px] sm:text-body-sm text-light-on-primary-container leading-tight mt-0.5">{{ $siteTagline }}</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-xl shrink-0">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="inline-flex items-center min-h-[44px] font-label text-label-lg border-b-2 transition-colors duration-state-change {{ $item['active'] ? 'text-emas border-emas' : 'text-on-biru-tua border-transparent hover:text-emas' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden lg:flex items-center shrink-0 gap-gutter-sm">
            @auth
                <x-button href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('admin.posts.index') }}" variant="primary" size="md">Buka Panel</x-button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-gutter-md rounded-DEFAULT border border-light-on-primary-container font-label text-label-lg text-on-biru-tua hover:bg-light-primary transition-colors duration-state-change">
                        Keluar
                    </button>
                </form>
            @else
                <x-button href="{{ route('login') }}" variant="primary" size="md">Masuk Portal</x-button>
            @endauth
        </div>

        <button type="button"
                class="lg:hidden inline-flex items-center justify-center w-11 h-11 shrink-0 rounded-DEFAULT border border-emas/60 text-on-biru-tua hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas"
                @click="mobileOpen = ! mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="menu-mobile"
                aria-label="Buka atau tutup menu navigasi">
            <span class="material-symbols-outlined text-[26px]" x-show="! mobileOpen" aria-hidden="true">menu</span>
            <span class="material-symbols-outlined text-[26px]" x-show="mobileOpen" x-cloak aria-hidden="true">close</span>
        </button>
    </div>

    <div id="menu-mobile"
         x-show="mobileOpen"
         x-cloak
         x-transition:enter="transition ease-surface-enter duration-surface-enter"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-surface-exit duration-surface-exit"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden border-t border-emas/40 bg-biru-tua shadow-lg">
        <nav aria-label="Navigasi seluler" class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-gutter-md flex flex-col gap-gutter-xs">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @if ($item['active']) aria-current="page" @endif
                   @click="mobileOpen = false"
                   class="flex items-center justify-between px-gutter-md py-gutter-sm min-h-[44px] rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-light-primary text-emas' : 'text-on-biru-tua hover:bg-light-primary hover:text-emas' }}">
                    <span>{{ $item['label'] }}</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                </a>
            @endforeach
            <div class="pt-gutter-sm mt-gutter-xs border-t border-light-primary-container flex flex-col gap-gutter-sm">
                @auth
                    <x-button href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('admin.posts.index') }}" variant="primary" size="md" class="w-full">Buka Panel</x-button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full inline-flex items-center justify-center min-h-[44px] px-gutter-md rounded-DEFAULT border border-light-on-primary-container font-label text-label-lg text-on-biru-tua hover:bg-light-primary transition-colors duration-state-change">
                            Keluar
                        </button>
                    </form>
                @else
                    <x-button href="{{ route('login') }}" variant="primary" size="md" class="w-full">Masuk Portal</x-button>
                @endauth
            </div>
        </nav>
    </div>
</header>
