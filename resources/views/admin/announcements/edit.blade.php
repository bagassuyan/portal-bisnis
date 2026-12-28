<x-layouts.admin title="Edit Pengumuman" active="admin.announcements.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Edit Pengumuman</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui isi, lampiran gambar, dan status publikasi {{ $announcement->title }}.</p>
    </section>

    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        @include('admin.announcements._form')
    </form>
</x-layouts.admin>
