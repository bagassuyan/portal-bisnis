<x-layouts.admin title="Tambah Startup" active="admin.startups.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Tambah Startup</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Isi data startup binaan untuk ditampilkan di direktori publik.</p>
    </section>

    <form method="POST" action="{{ route('admin.startups.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.startups._form')
    </form>
</x-layouts.admin>
