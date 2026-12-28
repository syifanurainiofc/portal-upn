@props(['paginator'])

@if ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $paginator->hasPages())
    <nav aria-label="Paginasi" class="flex flex-wrap items-center justify-center gap-sm pt-lg">
        @if ($paginator->onFirstPage())
            <span class="px-md py-sm rounded border border-outline-variant text-outline cursor-not-allowed font-label text-label-md">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-md py-sm rounded bg-surface-container-lowest border border-outline-variant text-primary hover:border-primary font-label text-label-md transition-colors">Sebelumnya</a>
        @endif

        @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span class="w-10 h-10 rounded bg-primary text-on-primary font-label text-label-md tabular-nums inline-flex items-center justify-center">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="w-10 h-10 rounded bg-surface-container-lowest border border-outline-variant text-on-surface hover:border-primary font-label text-label-md tabular-nums inline-flex items-center justify-center transition-colors">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-md py-sm rounded bg-surface-container-lowest border border-outline-variant text-primary hover:border-primary font-label text-label-md transition-colors">Berikutnya</a>
        @else
            <span class="px-md py-sm rounded border border-outline-variant text-outline cursor-not-allowed font-label text-label-md">Berikutnya</span>
        @endif
    </nav>
@endif
