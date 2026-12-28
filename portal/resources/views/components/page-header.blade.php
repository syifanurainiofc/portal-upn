@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="bg-primary text-on-primary py-2xl border-b-4 border-gold-accent">
    <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg lg:flex-row lg:items-end lg:justify-between">
        <div class="flex flex-col gap-xs">
            @if (count($breadcrumbs) > 0)
                <nav aria-label="Breadcrumb" class="flex items-center gap-xs text-primary-container font-body text-body-sm flex-wrap">
                    @foreach ($breadcrumbs as $index => $crumb)
                        @if ($crumb['url'] ?? null)
                            <a href="{{ $crumb['url'] }}" class="hover:text-gold-accent transition-colors">{{ $crumb['label'] }}</a>
                        @else
                            <span class="text-gold-accent">{{ $crumb['label'] }}</span>
                        @endif
                        @if (! $loop->last)
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                        @endif
                    @endforeach
                </nav>
            @endif
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-primary">{{ $title }}</h1>
            @if ($subtitle)
                <p class="font-body text-body-lg text-primary-container max-w-prose">{{ $subtitle }}</p>
            @endif
        </div>

        @if (isset($actions))
            <div class="w-full lg:w-auto shrink-0">
                {{ $actions }}
            </div>
        @endif
    </div>
</section>
