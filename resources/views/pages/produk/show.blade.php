@php
    use Illuminate\Support\Facades\Storage;

    $imagePath = $product->image;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
            ? asset($imagePath)
            : Storage::url($imagePath))
        : asset('images/favicon.svg');
    $startup = $product->startup;
@endphp

<x-layouts.public :title="$product->name" :meta-description="$product->description">
    <section class="bg-biru-tua text-on-biru-tua border-b border-emas">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-gutter-xl lg:py-14 flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
                    <li><a href="{{ route('beranda') }}" class="hover:text-emas transition-colors duration-state-change">Beranda</a></li>
                    <li aria-hidden="true" class="flex items-center text-emas"><span class="material-symbols-outlined text-[14px]">chevron_right</span></li>
                    <li><a href="{{ route('produk.index') }}" class="hover:text-emas transition-colors duration-state-change">Katalog Produk</a></li>
                    <li aria-hidden="true" class="flex items-center text-emas"><span class="material-symbols-outlined text-[14px]">chevron_right</span></li>
                    <li><span aria-current="page" class="text-emas font-semibold">{{ $product->name }}</span></li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-5 rounded-lg bg-white p-gutter-md overflow-hidden border-2 border-emas">
                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-56 sm:h-72 object-cover rounded-DEFAULT">
                </div>
                <div class="lg:col-span-7 flex flex-col items-start gap-gutter-sm min-w-0">
                    <span class="font-mono text-mono-md text-emas">{{ $product->slug }}</span>
                    <h1 class="font-headline text-headline-lg-mobile md:text-display-lg text-on-biru-tua text-balance">{{ $product->name }}</h1>
                    @if ($startup)
                        <p class="font-body text-body-lg text-light-on-primary-container">
                            Produk dari <a href="{{ route('startup.show', $startup->slug) }}" class="font-semibold text-emas hover:underline">{{ $startup->name }}</a>
                        </p>
                    @endif
                    <p class="font-headline text-headline-md text-emas tabular-nums pt-gutter-xs">
                        Rp {{ number_format((int) $product->price, 0, ',', '.') }}<span class="font-body text-body-lg text-light-on-primary-container">{{ $product->unit }}</span>
                    </p>
                    <div class="flex flex-col sm:flex-row flex-wrap gap-gutter-md pt-gutter-md w-full sm:w-auto">
                        @if ($startup)
                            <x-button :href="route('startup.show', $startup->slug).'#produk'" variant="primary" size="md" class="w-full sm:w-auto">
                                <span>Lihat Startup</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </x-button>
                        @endif
                        <x-button :href="route('produk.index')" variant="outline-light" size="md" class="w-full sm:w-auto">Kembali ke Katalog</x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
        <article class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-xl flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm sm:text-headline-md text-biru-tua">Tentang Produk</h2>
            <p class="font-body text-body-md sm:text-body-lg text-light-on-surface leading-relaxed">{{ $product->description }}</p>
        </article>

        @if ($otherProducts->count() > 0)
            <section class="flex flex-col gap-gutter-lg" aria-labelledby="judul-produk-lain">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                    <h2 id="judul-produk-lain" class="font-headline text-headline-lg-mobile md:text-headline-md text-biru-tua">Produk Lain dari Startup Ini</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                    @foreach ($otherProducts as $other)
                        <x-product-card :product="$other" />
                    @endforeach
                </div>
            </section>
        @endif
    </section>
</x-layouts.public>
