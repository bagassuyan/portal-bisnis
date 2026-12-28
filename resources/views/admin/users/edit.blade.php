<x-layouts.admin title="Edit Pengguna" active="admin.users.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Edit Pengguna</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui nama, email, peran, atau kata sandi {{ $user->name }}.</p>
    </section>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        @include('admin.users._form')
    </form>
</x-layouts.admin>
