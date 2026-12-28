<x-layouts.admin :title="$title" :active="$active">
    <section class="flex flex-col gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua text-balance">{{ $title }}</h1>
        <p class="font-body text-body-md sm:text-body-lg text-light-on-surface-variant text-pretty">{{ $description }}</p>
    </section>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <form method="GET" action="{{ url()->current() }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-gutter-sm w-full sm:max-w-md">
                <div class="flex flex-col gap-gutter-xs flex-1">
                    <label for="q" class="font-label text-label-md text-biru-tua">Pencarian</label>
                    <input id="q"
                           name="q"
                           type="search"
                           value="{{ $q }}"
                           maxlength="100"
                           placeholder="{{ $placeholder }}"
                           @error('q') aria-invalid="true" @enderror
                           class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('q') ? 'border-light-error' : 'border-light-outline-variant' }}">
                </div>
                <x-button type="submit" variant="navy" size="md">Cari</x-button>
            </form>
            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                Menampilkan {{ $items->firstItem() ?? 0 }}&ndash;{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }}
            </span>
        </div>

        @if ($errors->any())
            <div role="alert" class="mx-gutter-lg mt-gutter-md rounded-DEFAULT bg-light-error-container text-light-on-error-container px-gutter-md py-gutter-sm font-body text-body-md">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[560px]">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        @foreach ($columns as $column)
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $item)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-gutter-lg py-gutter-md font-title text-title-md text-biru-tua">{{ $item['label'] }}</td>
                            @foreach (array_slice($item['cells'], 1) as $cell)
                                <td class="px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) }}" class="px-gutter-lg py-section text-center font-body text-body-md text-light-on-surface-variant">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="px-gutter-lg py-gutter-md border-t border-light-outline-variant">
                {{ $items->links() }}
            </div>
        @endif
    </section>
</x-layouts.admin>
