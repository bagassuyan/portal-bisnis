<footer class="bg-biru-tua text-on-biru-tua border-t border-emas">
    <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-gutter-xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-xl">
        <div class="sm:col-span-2 lg:col-span-5 flex flex-col gap-gutter-sm">
            <span class="font-headline text-title-lg text-emas">Sekolah Tinggi Bisnis Nusantara</span>
            <p class="font-body text-body-md text-light-on-primary-container max-w-prose text-pretty">
                Jl. Jenderal Sudirman Kav. 45, Jakarta Selatan 12930. Pusat pendidikan manajemen, kewirausahaan, dan inkubasi bisnis terkemuka.
            </p>
        </div>
        <div class="lg:col-span-3 flex flex-col gap-gutter-sm">
            <span class="font-label text-label-lg text-emas">Navigasi Portal</span>
            <a href="{{ route('beranda') }}" class="font-body text-body-md text-light-on-primary-container hover:text-emas transition-colors duration-state-change py-gutter-xs sm:py-0">Beranda</a>
            <a href="{{ route('berita.index') }}" class="font-body text-body-md text-light-on-primary-container hover:text-emas transition-colors duration-state-change py-gutter-xs sm:py-0">Berita Kampus</a>
            <a href="{{ route('startup.index') }}" class="font-body text-body-md text-light-on-primary-container hover:text-emas transition-colors duration-state-change py-gutter-xs sm:py-0">Daftar Startup</a>
            <a href="{{ route('produk.index') }}" class="font-body text-body-md text-light-on-primary-container hover:text-emas transition-colors duration-state-change py-gutter-xs sm:py-0">Katalog Produk</a>
        </div>
        <div class="sm:col-span-2 lg:col-span-4 flex flex-col gap-gutter-sm">
            <span class="font-label text-label-lg text-emas">Kontak Inkubator</span>
            <p class="font-body text-body-md text-light-on-primary-container">
                Email: <a href="mailto:inkubator@stbn.ac.id" class="hover:text-emas transition-colors duration-state-change">inkubator@stbn.ac.id</a>
            </p>
            <p class="font-mono text-mono-md text-light-on-primary-container tabular-nums">(021) 5790-4412</p>
        </div>
    </div>
    <div class="border-t border-light-primary-container">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
            <span>&copy; {{ date('Y') }} Sekolah Tinggi Bisnis Nusantara. Hak cipta dilindungi.</span>
            <span>Inkubator Bisnis Mahasiswa &amp; Produk</span>
        </div>
    </div>
</footer>
