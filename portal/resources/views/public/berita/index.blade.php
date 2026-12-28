<x-public-layout title="Berita">
    <x-page-header title="Berita & Warta Kampus" subtitle="Informasi terkini mengenai kegiatan akademik, inovasi riset, prestasi mahasiswa, serta kerja sama kelembagaan." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Berita'],
    ]">
        <x-slot:actions>
            <form action="{{ route('berita.index') }}" method="GET" class="w-full lg:w-80">
                @if ($activeCategory && $activeCategory !== 'Semua Kategori')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <label class="flex flex-col gap-xs">
                    <span class="sr-only">Cari berita</span>
                    <div class="relative flex items-center">
                        <span aria-hidden="true" class="material-symbols-outlined text-title-md text-outline absolute left-md pointer-events-none">search</span>
                        <input type="search" name="q" value="{{ $query }}" placeholder="Cari judul atau topik berita..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-2xl pr-md py-sm font-body text-body-md text-on-surface placeholder:text-outline focus:border-gold-accent focus:ring-2 focus:ring-gold-accent/30 focus:outline-none">
                    </div>
                </label>
            </form>
        </x-slot:actions>
    </x-page-header>

    <section class="py-xl max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
        <div class="flex flex-col gap-md lg:flex-row lg:items-center lg:justify-between border-b border-outline-variant pb-md">
            <div class="flex items-center gap-sm flex-wrap">
                @php $allCategories = array_merge(['Semua Kategori'], $categories); @endphp
                @foreach ($allCategories as $category)
                    @php $isActive = ($activeCategory ?: 'Semua Kategori') === $category; @endphp
                    <a href="{{ route('berita.index', array_filter(['kategori' => $category !== 'Semua Kategori' ? $category : null, 'q' => $query ?: null])) }}"
                        @class([
                            'px-md py-xs rounded-full font-label text-label-md transition-colors duration-150',
                            'bg-primary text-on-primary' => $isActive,
                            'bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary' => ! $isActive,
                        ])>{{ $category }}</a>
                @endforeach
            </div>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Menampilkan {{ $posts->count() }} berita terbaru</span>
        </div>

        @if ($featured)
            <article class="bg-surface-container-lowest rounded-md border border-outline-variant overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <img src="{{ asset($featured['image_path']) }}" alt="{{ $featured['title'] }}" class="w-full h-72 lg:h-full object-cover">
                </div>
                <div class="lg:col-span-6 p-xl flex flex-col justify-between gap-md">
                    <div class="flex flex-col gap-sm">
                        <div class="flex flex-wrap items-center gap-md">
                            <span class="px-sm py-xs rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Berita Utama · {{ $featured['category'] }}</span>
                            <span class="font-body text-body-sm text-outline tabular-nums">{{ $featured['date'] }}</span>
                        </div>
                        <h2 class="font-headline text-headline-lg text-primary">
                            <a href="{{ route('berita.show', $featured['slug']) }}" class="hover:underline">{{ $featured['title'] }}</a>
                        </h2>
                        <p class="font-body text-body-lg text-on-surface-variant">{{ $featured['excerpt'] }}</p>
                    </div>
                    <div class="flex flex-col gap-md sm:flex-row sm:items-center sm:justify-between pt-md border-t border-outline-variant">
                        <span class="font-body text-body-sm text-on-surface-variant">Oleh: {{ $featured['author'] }}</span>
                        <a href="{{ route('berita.show', $featured['slug']) }}" class="inline-flex items-center gap-xs px-md py-sm rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-150 self-start">
                            <span class="font-label text-label-lg">Baca Artikel</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </article>
        @endif

        @if ($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($posts as $post)
                    <x-news-card :post="$post" />
                @endforeach
            </div>
        @elseif (! $featured)
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-xl text-center">
                <p class="font-title text-title-lg text-primary">Berita tidak ditemukan.</p>
                <p class="font-body text-body-md text-on-surface-variant mt-xs">Coba ubah kata kunci atau kategori pencarian.</p>
            </div>
        @endif

        <x-pagination :paginator="$posts" />
    </section>
</x-public-layout>
