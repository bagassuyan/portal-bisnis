<x-layouts.public title="Katalog Produk" meta-description="Katalog produk dan layanan hasil karya startup binaan Sekolah Tinggi Bisnis Nusantara.">
    <x-page-hero
        title="Katalog Produk Binaan"
        subtitle="Produk digital, layanan bisnis, dan karya kreatif inovatif dari startup mahasiswa dan alumni STBN yang siap bermitra."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Katalog Produk'],
        ]">
        <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-emas">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">inventory_2</span>
            {{ $totalPublished }} Produk Publik
        </span>
    </x-page-hero>

    <section class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-xl">
        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
            <form action="{{ route('produk.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-md items-end">
                <div class="sm:col-span-8 flex flex-col gap-gutter-xs">
                    <label for="q" class="font-label text-label-md text-biru-tua">Cari Produk atau Startup</label>
                    <input type="text"
                           id="q"
                           name="q"
                           value="{{ old('q', request('q')) }}"
                           maxlength="100"
                           placeholder="Nama produk, deskripsi, atau nama startup..."
                           class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded-DEFAULT border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface placeholder:text-light-outline focus:border-emas focus:ring-emas">
                </div>
                <div class="sm:col-span-4 flex flex-row flex-wrap items-center gap-gutter-sm">
                    <x-button type="submit" variant="primary" size="md" class="flex-1 sm:flex-none">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                        <span>Cari</span>
                    </x-button>
                    @if (request()->filled('q'))
                        <x-button :href="route('produk.index')" variant="outline" size="md">Reset</x-button>
                    @endif
                </div>
            </form>

            @if ($errors->any())
                <div class="rounded-md bg-light-error-container text-light-on-error-container border border-light-error/30 p-gutter-md font-body text-body-md" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan <span class="font-semibold text-biru-tua">{{ $products->firstItem() ?? 0 }}&ndash;{{ $products->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-biru-tua">{{ $products->total() }}</span> produk binaan
                </p>
            </div>

            @if ($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" :startup="$product->startup" />
                    @endforeach
                </div>

                <div class="pt-gutter-sm flex justify-center overflow-x-auto">
                    {{ $products->links() }}
                </div>
            @else
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl flex flex-col items-center text-center gap-gutter-md">
                    <div class="w-16 h-16 rounded-full bg-light-surface-container flex items-center justify-center text-biru-tua">
                        <span class="material-symbols-outlined text-[32px]" aria-hidden="true">travel_explore</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs max-w-md">
                        <h2 class="font-title text-title-lg text-biru-tua">Produk tidak ditemukan</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada produk publik yang cocok dengan kata kunci pencarian Anda.</p>
                    </div>
                    <x-button :href="route('produk.index')" variant="navy" size="md">Tampilkan Semua Produk</x-button>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
