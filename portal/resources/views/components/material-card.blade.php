@props(['material'])

<article class="bg-surface-container-lowest text-on-surface rounded-md border border-outline-variant p-lg flex flex-col justify-between gap-md h-full">
    <header class="flex flex-col gap-xs">
        <div class="flex items-center justify-between gap-sm">
            <span class="px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">{{ $material['level'] }}</span>
            <span class="font-mono text-mono-sm text-outline">{{ $material['file_type'] }} · {{ $material['file_size'] }}</span>
        </div>
        <h3 class="font-title text-title-lg text-on-surface pt-xs">
            <a href="{{ route('perangkat-ajar.show', $material['slug']) }}" class="hover:text-primary transition-colors duration-150">{{ $material['title'] }}</a>
        </h3>
        <p class="font-body text-body-sm text-secondary">{{ $material['program_studi'] }} · {{ $material['subject'] }}</p>
    </header>
    <p class="font-body text-body-md text-on-surface-variant">{{ $material['description'] }}</p>
    <footer class="pt-md border-t border-outline-variant flex items-center justify-between gap-sm">
        <span class="font-body text-body-sm text-outline tabular-nums">{{ number_format($material['download_count'], 0, ',', '.') }} Unduhan</span>
        <a href="{{ route('perangkat-ajar.download', $material['slug']) }}" class="inline-flex items-center gap-xs px-md py-sm rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-150 ease-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
            <span class="font-label text-label-lg">Unduh</span>
        </a>
    </footer>
</article>
