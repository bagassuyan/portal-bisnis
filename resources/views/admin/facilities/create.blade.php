<x-layouts.admin title="Tambah Fasilitas" active="admin.facilities.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Tambah Fasilitas</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Tambahkan fasilitas baru untuk ditampilkan di beranda publik.</p>
    </section>

    <form method="POST" action="{{ route('admin.facilities.store') }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.facilities._form')
    </form>
</x-layouts.admin>
