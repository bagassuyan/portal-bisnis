<x-layouts.admin title="Edit Pengaturan Situs" active="admin.settings.index">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Edit Pengaturan Situs</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Perbarui nilai pengaturan <span class="font-mono">{{ $setting->key }}</span>.</p>
    </section>

    <form method="POST" action="{{ route('admin.settings.update', $setting) }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        @include('admin.settings._form')
    </form>
</x-layouts.admin>
