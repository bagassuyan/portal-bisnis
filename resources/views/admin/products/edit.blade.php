<x-layouts.admin title="Edit Produk" active="admin.products.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Edit Produk</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui detail, gambar, dan status publikasi {{ $product->name }}.</p>
    </section>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        @include('admin.products._form')
    </form>
</x-layouts.admin>
