<x-layouts.admin :title="'Detail '.$facility->name" active="admin.facilities.index">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">{{ $facility->name }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Urutan tampil: {{ $facility->sort_order }}</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-gutter-sm">
            <x-button href="{{ route('admin.facilities.edit', $facility) }}" variant="primary" size="md" class="w-full sm:w-auto">Edit Fasilitas</x-button>
            <x-button href="{{ route('admin.facilities.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Kembali</x-button>
        </div>
    </section>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Ikon</dt>
                <dd class="font-body text-body-md text-biru-tua">{{ $facility->icon ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Urutan</dt>
                <dd class="font-body text-body-md text-biru-tua tabular-nums">{{ $facility->sort_order }}</dd>
            </div>
        </dl>
        <div class="border-t border-light-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-lg text-biru-tua">Deskripsi</h2>
            <p class="font-body text-body-md text-light-on-surface whitespace-pre-line">{{ $facility->description }}</p>
        </div>
    </section>
</x-layouts.admin>
