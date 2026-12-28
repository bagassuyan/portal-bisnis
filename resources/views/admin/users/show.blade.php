<x-layouts.admin :title="'Detail '.$user->name" active="admin.users.index">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">{{ $user->name }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant break-all">{{ $user->email }}</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-gutter-sm">
            <x-button href="{{ route('admin.users.edit', $user) }}" variant="primary" size="md" class="w-full sm:w-auto">Edit Pengguna</x-button>
            <x-button href="{{ route('admin.users.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Kembali</x-button>
        </div>
    </section>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Peran</dt>
                <dd class="font-body text-body-md text-biru-tua uppercase">{{ $user->role }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Berita Ditulis</dt>
                <dd class="font-body text-body-md text-biru-tua tabular-nums">{{ $user->posts()->count() }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-md text-light-on-surface-variant">Pengumuman Ditulis</dt>
                <dd class="font-body text-body-md text-biru-tua tabular-nums">{{ $user->announcements()->count() }}</dd>
            </div>
        </dl>
    </section>
</x-layouts.admin>
