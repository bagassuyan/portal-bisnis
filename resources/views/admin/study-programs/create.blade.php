<x-layouts.admin title="Tambah Program Studi" active="admin.study-programs.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Tambah Program Studi</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Tambahkan program studi baru untuk ditampilkan di beranda publik.</p>
    </section>

    <form method="POST" action="{{ route('admin.study-programs.store') }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.study-programs._form')
    </form>
</x-layouts.admin>
