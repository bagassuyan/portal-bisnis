<x-layouts.admin title="Tambah Pengguna" active="admin.users.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Tambah Pengguna</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Buat akun admin atau editor untuk mengelola portal.</p>
    </section>

    <form method="POST" action="{{ route('admin.users.store') }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.users._form')
    </form>
</x-layouts.admin>
