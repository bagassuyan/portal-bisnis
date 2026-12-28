<x-layouts.admin title="Dashboard Admin" active="admin.dashboard">
    <section class="flex flex-col gap-gutter-sm">
        <span class="self-start inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-emas-muda text-on-emas-muda font-label text-label-sm">
            Ringkasan Portal
        </span>
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua text-balance">Dashboard Admin</h1>
        <p class="font-body text-body-md sm:text-body-lg text-light-on-surface-variant text-pretty">
            Selamat datang, {{ auth()->user()->name }}. Kelola konten publik dan pantau ringkasan data portal inkubator bisnis mahasiswa.
        </p>
    </section>

    <section aria-label="Ringkasan data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        @foreach ($cards as $card)
            @if ($card['route'])
                <a href="{{ $card['route'] }}" class="group rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-xs hover:border-emas transition-colors duration-state-change">
                    <span class="font-label text-label-md text-light-on-surface-variant">{{ $card['label'] }}</span>
                    <span class="font-headline text-headline-md text-biru-tua tabular-nums">{{ $card['count'] }}</span>
                    <span class="font-label text-label-md text-biru-tua inline-flex items-center gap-gutter-xs group-hover:text-light-secondary">
                        Kelola <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                    </span>
                </a>
            @else
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface-variant">{{ $card['label'] }}</span>
                    <span class="font-headline text-headline-md text-biru-tua tabular-nums">{{ $card['count'] }}</span>
                </div>
            @endif
        @endforeach
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
            <div class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-biru-tua">Berita Terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="font-label text-label-md text-biru-tua hover:text-light-secondary">Lihat Semua</a>
            </div>
            <ul class="divide-y divide-light-outline-variant">
                @forelse ($latestPosts as $post)
                    <li class="px-gutter-lg py-gutter-md flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-secondary">{{ $post->category }} • {{ $post->published_at?->translatedFormat('d M Y') ?? 'Belum terbit' }}</span>
                        <span class="font-title text-title-md text-biru-tua">{{ $post->title }}</span>
                    </li>
                @empty
                    <li class="px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant">Belum ada berita.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
            <div class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-biru-tua">Pengumuman Terbaru</h2>
                <a href="{{ route('admin.announcements.index') }}" class="font-label text-label-md text-biru-tua hover:text-light-secondary">Lihat Semua</a>
            </div>
            <ul class="divide-y divide-light-outline-variant">
                @forelse ($latestAnnouncements as $announcement)
                    <li class="px-gutter-lg py-gutter-md flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-secondary">{{ $announcement->category }} • {{ $announcement->published_at?->translatedFormat('d M Y') ?? 'Belum terbit' }}</span>
                        <span class="font-title text-title-md text-biru-tua">{{ $announcement->title }}</span>
                    </li>
                @empty
                    <li class="px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman.</li>
                @endforelse
            </ul>
        </div>
    </section>
</x-layouts.admin>
