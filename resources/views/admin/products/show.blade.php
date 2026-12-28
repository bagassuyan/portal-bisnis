@php
    $imagePath = $product->image;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
            ? asset($imagePath)
            : Illuminate\Support\Facades\Storage::url($imagePath))
        : asset('images/favicon.svg');
@endphp

<x-layouts.admin :title="'Detail '.$product->name" active="admin.products.index">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">{{ $product->name }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $product->slug }}</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-gutter-sm">
            <x-button href="{{ route('admin.products.edit', $product) }}" variant="primary" size="md" class="w-full sm:w-auto">Edit Produk</x-button>
            <x-button href="{{ route('admin.products.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Kembali</x-button>
        </div>
    </section>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col sm:flex-row items-start gap-gutter-lg">
        <img src="{{ $imageUrl }}" alt="Gambar {{ $product->name }}" class="w-full sm:w-48 h-48 rounded-md bg-light-surface-container border border-light-outline-variant object-cover shrink-0">

        <div class="flex flex-col gap-gutter-md flex-1 min-w-0 w-full">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Startup</dt>
                    <dd class="font-body text-body-md text-biru-tua">{{ $product->startup?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Status</dt>
                    <dd class="font-body text-body-md text-biru-tua font-semibold">{{ $product->is_published ? 'Tayang (Published)' : 'Draf' }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-md text-light-on-surface-variant">Harga</dt>
                    <dd class="font-headline text-headline-sm text-biru-tua">Rp {{ number_format((int) $product->price, 0, ',', '.') }}{{ $product->unit }}</dd>
                </div>
            </dl>

            <div class="border-t border-light-outline-variant pt-gutter-md flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-md text-biru-tua">Deskripsi</h2>
                <p class="font-body text-body-md text-light-on-surface">{{ $product->description }}</p>
            </div>

            <div class="flex flex-wrap gap-gutter-md pt-gutter-xs">
                <a href="{{ route('produk.show', $product->slug) }}" class="font-label text-label-md text-biru-tua hover:text-light-secondary">Halaman Publik</a>
                @if ($product->startup)
                    <a href="{{ route('startup.show', $product->startup->slug) }}" class="font-label text-label-md text-biru-tua hover:text-light-secondary">Halaman Startup</a>
                @endif
            </div>
        </div>
    </section>
</x-layouts.admin>
