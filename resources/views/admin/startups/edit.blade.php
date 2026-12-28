<x-layouts.admin title="Edit Startup" active="admin.startups.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Edit Startup</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui profil, logo, dan status publikasi {{ $startup->name }}.</p>
    </section>

    <form method="POST" action="{{ route('admin.startups.update', $startup) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        @include('admin.startups._form')
    </form>
</x-layouts.admin>
