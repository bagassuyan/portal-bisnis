<x-layouts.admin title="Tambah Produk" active="admin.products.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Tambah Produk</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Tambahkan produk atau layanan baru dari startup binaan.</p>
    </section>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.products._form')
    </form>
</x-layouts.admin>
