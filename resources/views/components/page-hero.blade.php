@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="bg-biru-tua text-on-biru-tua border-b border-emas">
    <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg py-gutter-xl lg:py-14 flex flex-col gap-gutter-md">
        @if (count($breadcrumbs) > 0)
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
                    @foreach ($breadcrumbs as $crumb)
                        @if (! $loop->first)
                            <li aria-hidden="true" class="flex items-center text-emas">
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </li>
                        @endif
                        <li class="flex items-center min-w-0">
                            @if (! empty($crumb['url']) && ! $loop->last)
                                <a href="{{ $crumb['url'] }}" class="hover:text-emas transition-colors duration-state-change">{{ $crumb['label'] }}</a>
                            @else
                                <span aria-current="page" class="text-emas font-semibold">{{ $crumb['label'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <div class="flex flex-col gap-gutter-sm max-w-3xl">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-biru-tua text-balance">{{ $title }}</h1>
            @if ($subtitle)
                <p class="font-body text-body-md sm:text-body-lg text-light-on-primary-container text-pretty">{{ $subtitle }}</p>
            @endif
        </div>

        @if ($slot->isNotEmpty())
            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
