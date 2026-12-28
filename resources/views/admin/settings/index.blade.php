<x-layouts.admin title="Kelola Pengaturan Situs" active="admin.settings.index">
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua">Kelola Pengaturan Situs</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Konfigurasi konten publik portal berdasarkan kunci dan grup.</p>
        </div>
        <x-button href="{{ route('admin.settings.create') }}" variant="primary" size="md" class="w-full sm:w-auto">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Pengaturan</span>
        </x-button>
    </section>

    @if (session('status'))
        <div class="rounded-md bg-light-surface-container-lowest border border-emas p-gutter-md font-body text-body-md text-biru-tua" role="status">
            {{ session('status') }}
        </div>
    @endif

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <div class="p-gutter-md sm:p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <form method="GET" action="{{ route('admin.settings.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-gutter-sm w-full sm:max-w-md">
                <div class="flex flex-col gap-gutter-xs flex-1">
                    <label for="q" class="font-label text-label-md text-biru-tua">Pencarian</label>
                    <input id="q" name="q" type="search" value="{{ $q }}" maxlength="100"
                           placeholder="Cari grup, kunci, atau nilai..."
                           class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('q') ? 'border-light-error' : 'border-light-outline-variant' }}">
                </div>
                <x-button type="submit" variant="navy" size="md">Cari</x-button>
            </form>
            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                Menampilkan {{ $items->firstItem() ?? 0 }}&ndash;{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }}
            </span>
        </div>

        @if ($errors->any())
            <div role="alert" class="mx-gutter-md sm:mx-gutter-lg mt-gutter-md rounded-DEFAULT bg-light-error-container text-light-on-error-container px-gutter-md py-gutter-sm font-body text-body-md">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Grup</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Kunci</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Nilai</th>
                        <th scope="col" class="px-gutter-md sm:px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $item)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md font-label text-label-md text-light-secondary">{{ $item->group }}</td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md">
                                <a href="{{ route('admin.settings.show', $item) }}" class="font-mono text-body-md text-biru-tua hover:text-light-secondary break-all">{{ $item->key }}</a>
                            </td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant max-w-md">{{ \Illuminate\Support\Str::limit(str_replace("\n", ' ', (string) $item->value), 120) }}</td>
                            <td class="px-gutter-md sm:px-gutter-lg py-gutter-md">
                                <div class="flex items-center justify-end flex-wrap gap-gutter-xs">
                                    <a href="{{ route('admin.settings.edit', $item) }}" class="inline-flex items-center min-h-[40px] px-gutter-sm rounded-DEFAULT border border-light-outline-variant font-label text-label-md text-biru-tua hover:border-emas">Edit</a>
                                    <form method="POST" action="{{ route('admin.settings.destroy', $item) }}" onsubmit="return confirm('Hapus pengaturan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center min-h-[40px] px-gutter-sm rounded-DEFAULT border border-light-error/40 font-label text-label-md text-light-error hover:bg-light-error-container">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-section text-center font-body text-body-md text-light-on-surface-variant">
                                Data pengaturan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="px-gutter-md sm:px-gutter-lg py-gutter-md border-t border-light-outline-variant overflow-x-auto">
                {{ $items->links() }}
            </div>
        @endif
    </section>
</x-layouts.admin>
