<x-layouts.admin title="Edit Berita" active="admin.posts.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Edit Berita</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui isi, gambar, dan status publikasi {{ $post->title }}.</p>
    </section>

    <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        @include('admin.posts._form')
    </form>
</x-layouts.admin>
