<x-layouts.admin title="Tambah Pengaturan Situs" active="admin.settings.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Tambah Pengaturan Situs</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Buat kunci pengaturan baru untuk konten publik portal.</p>
    </section>

    <form method="POST" action="{{ route('admin.settings.store') }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.settings._form')
    </form>
</x-layouts.admin>
