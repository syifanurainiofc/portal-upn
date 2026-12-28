<x-public-layout title="Pengumuman">
    <x-page-header title="Pengumuman Resmi" subtitle="Informasi resmi kampus untuk mahasiswa, dosen, dan civitas akademika Universitas Pendidikan Nusantara." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Pengumuman'],
    ]">
        <x-slot:actions>
            <form action="{{ route('pengumuman.index') }}" method="GET" class="w-full lg:w-80">
                <label class="flex flex-col gap-xs">
                    <span class="sr-only">Cari pengumuman</span>
                    <div class="relative flex items-center">
                        <span aria-hidden="true" class="material-symbols-outlined text-title-md text-outline absolute left-md pointer-events-none">search</span>
                        <input type="search" name="q" value="{{ $query }}" placeholder="Cari pengumuman..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-2xl pr-md py-sm font-body text-body-md text-on-surface placeholder:text-outline focus:border-gold-accent focus:ring-2 focus:ring-gold-accent/30 focus:outline-none">
                    </div>
                </label>
            </form>
        </x-slot:actions>
    </x-page-header>

    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
            <div class="flex items-center justify-between gap-md border-b border-outline-variant pb-md">
                <x-section-heading eyebrow="Informasi Kampus" title="Daftar Pengumuman" />
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums shrink-0">{{ $posts->total() }} pengumuman</span>
            </div>

            @if ($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                    @foreach ($posts as $post)
                        <article class="bg-surface-container-lowest rounded-md border border-outline-variant p-lg flex flex-col gap-md h-full">
                            <div class="flex items-center gap-sm">
                                <span class="material-symbols-outlined text-title-lg text-gold-accent" aria-hidden="true">campaign</span>
                                <span class="font-label text-label-sm text-secondary tabular-nums">{{ $post['date'] }}</span>
                            </div>
                            <h2 class="font-title text-title-lg text-on-surface">
                                <a href="{{ route('pengumuman.show', $post['slug']) }}" class="hover:text-primary transition-colors">{{ $post['title'] }}</a>
                            </h2>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $post['excerpt'] }}</p>
                            <a href="{{ route('pengumuman.show', $post['slug']) }}" class="mt-auto font-label text-label-md text-primary hover:underline inline-flex items-center gap-xs">
                                Baca Selengkapnya
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-xl text-center">
                    <p class="font-title text-title-lg text-primary">Pengumuman tidak ditemukan.</p>
                    <p class="font-body text-body-md text-on-surface-variant mt-xs">Coba gunakan kata kunci lain.</p>
                </div>
            @endif

            <x-pagination :paginator="$posts" />
        </div>
    </section>
</x-public-layout>
