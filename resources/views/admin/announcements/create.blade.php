<x-layouts.admin title="Tambah Pengumuman" active="admin.announcements.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Tambah Pengumuman</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Isi pengumuman resmi baru untuk ditampilkan di beranda dan halaman pengumuman.</p>
    </section>

    <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.announcements._form')
    </form>
</x-layouts.admin>
