<x-layouts.admin :title="'Detail '.$setting->key" active="admin.settings.index">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua font-mono break-all">{{ $setting->key }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Grup: {{ $setting->group }}</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-gutter-sm">
            <x-button href="{{ route('admin.settings.edit', $setting) }}" variant="primary" size="md" class="w-full sm:w-auto">Edit Pengaturan</x-button>
            <x-button href="{{ route('admin.settings.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Kembali</x-button>
        </div>
    </section>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
        <div>
            <h2 class="font-label text-label-md text-light-on-surface-variant">Nilai</h2>
            <p class="font-body text-body-md text-light-on-surface whitespace-pre-line break-words mt-gutter-xs">{{ $setting->value ?: '—' }}</p>
        </div>
    </section>
</x-layouts.admin>
