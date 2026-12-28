@php
    $logoPath = $startup->logo;
    $logoUrl = $logoPath
        ? (str_starts_with($logoPath, 'images/') && is_file(public_path($logoPath))
            ? asset($logoPath)
            : Illuminate\Support\Facades\Storage::url($logoPath))
        : asset('images/favicon.svg');
@endphp

<x-layouts.admin :title="'Detail '.$startup->name" active="admin.startups.index">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">{{ $startup->name }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $startup->slug }}</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-gutter-sm">
            <x-button href="{{ route('admin.startups.edit', $startup) }}" variant="primary" size="md" class="w-full sm:w-auto">Edit Startup</x-button>
            <x-button href="{{ route('admin.startups.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Kembali</x-button>
        </div>
    </section>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
        <div class="flex flex-col sm:flex-row items-start gap-gutter-lg">
            <img src="{{ $logoUrl }}" alt="Logo {{ $startup->name }}" class="w-24 h-24 rounded-md bg-white border border-light-outline-variant object-contain p-gutter-sm shrink-0">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md flex-1 w-full">
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Status</dt>
                    <dd class="font-body text-body-md text-biru-tua font-semibold">{{ $startup->is_published ? 'Tayang (Published)' : 'Draf' }}{{ $startup->featured ? ' · Unggulan' : '' }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Pendiri</dt>
                    <dd class="font-body text-body-md text-biru-tua">{{ $startup->founder_name }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Program Studi</dt>
                    <dd class="font-body text-body-md text-biru-tua">{{ $startup->studyProgram?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Tahap / Sektor / Batch</dt>
                    <dd class="font-body text-body-md text-biru-tua">{{ $startup->stage }} · {{ $startup->sector ?? '—' }} · {{ $startup->batch ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Email</dt>
                    <dd class="font-body text-body-md text-biru-tua break-all">{{ $startup->email ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Telepon</dt>
                    <dd class="font-body text-body-md text-biru-tua">{{ $startup->phone ?? '—' }}</dd>
                </div>
            </dl>
        </div>

        <div class="border-t border-light-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-lg text-biru-tua">Deskripsi</h2>
            <p class="font-body text-body-md text-light-on-surface">{{ $startup->description }}</p>
            @if ($startup->long_description)
                <p class="font-body text-body-md text-light-on-surface whitespace-pre-line">{{ $startup->long_description }}</p>
            @endif
        </div>

        <div class="border-t border-light-outline-variant pt-gutter-md flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-biru-tua">Produk Startup ({{ $startup->products->count() }})</h2>
                <div class="flex flex-wrap gap-gutter-sm">
                    <a href="{{ route('startup.show', $startup->slug) }}" class="font-label text-label-md text-biru-tua hover:text-light-secondary">Halaman Publik</a>
                    <a href="{{ route('admin.products.create') }}" class="font-label text-label-md text-biru-tua hover:text-light-secondary">Tambah Produk</a>
                </div>
            </div>
            <ul class="flex flex-col gap-gutter-xs">
                @forelse ($startup->products as $product)
                    <li class="flex flex-wrap items-center justify-between gap-gutter-xs py-gutter-xs border-b border-light-outline-variant last:border-0">
                        <span class="font-body text-body-md text-light-on-surface">{{ $product->name }} {{ $product->is_published ? '' : '(Draf)' }}</span>
                        <a href="{{ route('admin.products.edit', $product) }}" class="font-label text-label-md text-biru-tua hover:text-light-secondary">Edit</a>
                    </li>
                @empty
                    <li class="font-body text-body-md text-light-on-surface-variant">Belum ada produk terkait.</li>
                @endforelse
            </ul>
        </div>
    </section>
</x-layouts.admin>
