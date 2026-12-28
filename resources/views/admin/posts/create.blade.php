<x-layouts.admin title="Tambah Berita" active="admin.posts.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Tambah Berita</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Isi artikel berita baru untuk diterbitkan di portal publik.</p>
    </section>

    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.posts._form')
    </form>
</x-layouts.admin>
