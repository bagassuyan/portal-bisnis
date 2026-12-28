<x-layouts.admin title="Edit Program Studi" active="admin.study-programs.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Edit Program Studi</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui data program studi {{ $program->name }}.</p>
    </section>

    <form method="POST" action="{{ route('admin.study-programs.update', $program) }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        @include('admin.study-programs._form')
    </form>
</x-layouts.admin>
