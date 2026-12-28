<x-layouts.admin title="Edit Fasilitas" active="admin.facilities.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Edit Fasilitas</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui data fasilitas {{ $facility->name }}.</p>
    </section>

    <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        @include('admin.facilities._form')
    </form>
</x-layouts.admin>
