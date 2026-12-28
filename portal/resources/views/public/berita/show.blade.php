<x-public-layout :title="$post['title']">
    <main class="py-2xl">
        <div class="max-w-7xl mx-auto px-md sm:px-xl grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
            <article class="lg:col-span-8 bg-surface-container-lowest rounded-md border border-outline-variant p-lg md:p-2xl flex flex-col gap-lg">
                <nav aria-label="Breadcrumb" class="flex items-center gap-xs text-on-surface-variant font-body text-body-sm flex-wrap">
                    <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                    <a href="{{ route('berita.index') }}" class="hover:text-primary">Berita</a>
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                    <span class="text-primary font-bold">Detail Berita</span>
                </nav>

                <header class="flex flex-col gap-md">
                    <div class="flex flex-wrap items-center gap-md">
                        <span class="px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">{{ $post['category'] }}</span>
                        <span class="font-body text-body-sm text-outline tabular-nums">{{ $post['date'] }}</span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-primary text-balance">{{ $post['title'] }}</h1>
                    <div class="flex flex-wrap items-center justify-between gap-sm py-sm border-y border-outline-variant">
                        <span class="font-body text-body-md text-on-surface-variant">Penulis: <strong class="text-on-surface">{{ $post['author'] }}</strong></span>
                        <div class="flex items-center gap-sm" x-data="{
                            copied: false,
                            salinTautan() {
                                navigator.clipboard?.writeText(window.location.href)
                                    .then(() => { this.copied = true; setTimeout(() => this.copied = false, 2000); })
                                    .catch(() => {});
                            },
                            bagikan() {
                                navigator.share?.({ title: document.title, url: window.location.href }).catch(() => {});
                            }
                        }">
                            <span class="font-label text-label-sm text-on-surface-variant">Bagikan:</span>
                            <button type="button" aria-label="Salin tautan artikel" @click="salinTautan()" class="w-8 h-8 rounded bg-surface-container-low hover:bg-primary-container text-primary flex items-center justify-center transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true" x-text="copied ? 'check' : 'link'">link</span>
                            </button>
                            <button type="button" aria-label="Bagikan artikel" @click="bagikan()" class="w-8 h-8 rounded bg-surface-container-low hover:bg-primary-container text-primary flex items-center justify-center transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">share</span>
                            </button>
                        </div>
                    </div>
                </header>

                <figure class="flex flex-col gap-xs">
                    <img src="{{ asset($post['image_path']) }}" alt="{{ $post['caption'] ?? $post['title'] }}" class="w-full h-72 md:h-96 object-cover rounded">
                    <figcaption class="font-body text-body-sm text-outline">{{ $post['caption'] ?? $post['excerpt'] }}</figcaption>
                </figure>

                <div class="flex flex-col gap-md max-w-prose">
                    @foreach (preg_split("/\n\n+/", trim($post['content'])) as $paragraph)
                        @if (str_starts_with($paragraph, '"') && str_ends_with($paragraph, '"'))
                            <blockquote class="border-l-4 border-gold-accent bg-surface-container-low p-lg rounded-r font-body text-body-lg text-primary italic">{{ $paragraph }}</blockquote>
                        @else
                            <p class="font-body text-body-lg text-on-surface-variant">{{ $paragraph }}</p>
                        @endif
                    @endforeach
                </div>

                <footer class="pt-lg border-t border-outline-variant">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        Kembali ke Daftar Berita
                    </a>
                </footer>
            </article>

            <aside aria-label="Berita terkait" class="lg:col-span-4 flex flex-col gap-lg">
                <div class="bg-surface-container-lowest rounded-md border border-outline-variant p-lg flex flex-col gap-md">
                    <h2 class="font-headline text-headline-md text-primary border-b border-outline-variant pb-sm">Berita Terkait</h2>
                    <ul class="divide-y divide-outline-variant flex flex-col">
                        @foreach ($related as $item)
                            <li class="py-md first:pt-0 last:pb-0 flex flex-col gap-xs">
                                <span class="font-label text-label-sm text-secondary">{{ $item['category'] }} · {{ $item['date'] }}</span>
                                <a href="{{ route('berita.show', $item['slug']) }}" class="font-title text-title-md text-on-surface hover:text-primary transition-colors">{{ $item['title'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-primary text-on-primary rounded-md p-lg flex flex-col gap-md">
                    <span class="font-label text-label-sm text-gold-accent uppercase tracking-wider">Repositori Terbuka</span>
                    <h3 class="font-headline text-headline-md text-on-primary">Butuh Modul Ajar?</h3>
                    <p class="font-body text-body-md text-primary-container">Unduh ratusan perangkat ajar terkurasi untuk semua jenjang pendidikan secara gratis.</p>
                    <a href="{{ route('perangkat-ajar.index') }}" class="inline-flex items-center justify-center gap-xs px-md py-sm rounded bg-gold-accent text-on-gold-accent hover:bg-secondary-container font-label text-label-lg transition-colors duration-150">
                        Buka Repositori
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </aside>
        </div>
    </main>
</x-public-layout>
