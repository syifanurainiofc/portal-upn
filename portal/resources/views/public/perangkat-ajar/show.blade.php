<x-public-layout :title="$material['title']">
    <x-page-header :title="$material['title']" :subtitle="$material['program_studi'] . ' · ' . $material['subject']" :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Perangkat Ajar', 'url' => route('perangkat-ajar.index')],
        ['label' => 'Detail Perangkat Ajar'],
    ]" />

    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
            <article class="lg:col-span-8 bg-surface-container-lowest rounded-md border border-outline-variant p-xl flex flex-col gap-lg">
                <div class="flex flex-wrap items-center gap-sm">
                    <span class="px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">{{ $material['level'] }}</span>
                    <span class="font-mono text-mono-sm text-outline">{{ $material['file_type'] }} · {{ $material['file_size'] }}</span>
                </div>
                <div class="flex flex-col gap-md">
                    <h2 class="font-headline text-headline-md text-primary">Deskripsi Perangkat Ajar</h2>
                    <p class="font-body text-body-lg text-on-surface-variant">{{ $material['description'] }}</p>
                </div>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-lg border-y border-outline-variant py-lg">
                    <div>
                        <dt class="font-label text-label-sm text-secondary uppercase tracking-wider">Program Studi</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $material['program_studi'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-sm text-secondary uppercase tracking-wider">Jenjang</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $material['level'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-sm text-secondary uppercase tracking-wider">Mata Pelajaran</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $material['subject'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-sm text-secondary uppercase tracking-wider">Jumlah Unduhan</dt>
                        <dd class="font-body text-body-md text-on-surface tabular-nums">{{ number_format($material['download_count'], 0, ',', '.') }}</dd>
                    </div>
                </dl>
                <div class="flex flex-wrap items-center gap-md">
                    <a href="{{ route('perangkat-ajar.download', $material['slug']) }}" class="inline-flex items-center gap-xs px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-150">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
                        <span class="font-label text-label-lg">Unduh Berkas</span>
                    </a>
                    <a href="{{ route('perangkat-ajar.index') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        Kembali ke Repositori
                    </a>
                </div>
            </article>

            <aside class="lg:col-span-4 bg-surface-container-lowest rounded-md border border-outline-variant p-lg flex flex-col gap-md">
                <h2 class="font-headline text-headline-md text-primary border-b border-outline-variant pb-sm">Perangkat Ajar Lainnya</h2>
                <ul class="divide-y divide-outline-variant flex flex-col">
                    @foreach ($related as $item)
                        <li class="py-md first:pt-0 last:pb-0 flex flex-col gap-xs">
                            <span class="font-label text-label-sm text-secondary">{{ $item['level'] }}</span>
                            <a href="{{ route('perangkat-ajar.show', $item['slug']) }}" class="font-title text-title-md text-on-surface hover:text-primary transition-colors">{{ $item['title'] }}</a>
                            <span class="font-body text-body-sm text-on-surface-variant">{{ $item['program_studi'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </section>
</x-public-layout>
