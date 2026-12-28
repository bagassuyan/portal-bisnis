<x-layouts.admin :title="'Detail '.$program->name" active="admin.study-programs.index">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">{{ $program->name }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->degree ?? 'Jenjang belum diisi' }}</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-gutter-sm">
            <x-button href="{{ route('admin.study-programs.edit', $program) }}" variant="primary" size="md" class="w-full sm:w-auto">Edit Program Studi</x-button>
            <x-button href="{{ route('admin.study-programs.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Kembali</x-button>
        </div>
    </section>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Jenjang</dt>
                <dd class="font-body text-body-md text-biru-tua">{{ $program->degree ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Durasi</dt>
                <dd class="font-body text-body-md text-biru-tua">{{ $program->duration ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Ikon</dt>
                <dd class="font-body text-body-md text-biru-tua">{{ $program->icon ?? '—' }}</dd>
            </div>
        </dl>
        <div class="border-t border-light-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-lg text-biru-tua">Deskripsi</h2>
            <p class="font-body text-body-md text-light-on-surface whitespace-pre-line">{{ $program->description ?: 'Belum ada deskripsi.' }}</p>
        </div>
        <div class="border-t border-light-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-lg text-biru-tua">Startup Terkait ({{ $program->startups()->count() }})</h2>
            <ul class="flex flex-col gap-gutter-xs">
                @forelse ($program->startups as $startup)
                    <li class="flex flex-wrap items-center justify-between gap-gutter-xs py-gutter-xs border-b border-light-outline-variant last:border-0">
                        <a href="{{ route('admin.startups.show', $startup) }}" class="font-body text-body-md text-biru-tua hover:text-light-secondary">{{ $startup->name }}</a>
                        <span class="font-label text-label-sm text-light-on-surface-variant">{{ $startup->is_published ? 'Tayang' : 'Draf' }}</span>
                    </li>
                @empty
                    <li class="font-body text-body-md text-light-on-surface-variant">Belum ada startup pada program studi ini.</li>
                @endforelse
            </ul>
        </div>
    </section>
</x-layouts.admin>
