<x-public-layout :title="$post['title']">
    <main class="py-2xl">
        <div class="max-w-7xl mx-auto px-md sm:px-xl grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
            <article class="lg:col-span-8 bg-surface-container-lowest rounded-md border border-outline-variant p-lg md:p-2xl flex flex-col gap-lg">
                <nav aria-label="Breadcrumb" class="flex items-center gap-xs text-on-surface-variant font-body text-body-sm flex-wrap">
                    <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                    <a href="{{ route('pengumuman.index') }}" class="hover:text-primary">Pengumuman</a>
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                    <span class="text-primary font-bold">Detail Pengumuman</span>
                </nav>

                <header class="flex flex-col gap-md">
                    <div class="flex flex-wrap items-center gap-md">
                        <span class="px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Pengumuman</span>
                        <span class="font-body text-body-sm text-outline tabular-nums">{{ $post['date'] }}</span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-primary text-balance">{{ $post['title'] }}</h1>
                    <p class="font-body text-body-md text-on-surface-variant border-y border-outline-variant py-sm">Oleh: <strong class="text-on-surface">{{ $post['author'] }}</strong></p>
                </header>

                <div class="flex flex-col gap-md max-w-prose">
                    @foreach (preg_split("/\n\n+/", trim($post['content'])) as $paragraph)
                        <p class="font-body text-body-lg text-on-surface-variant">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <footer class="pt-lg border-t border-outline-variant">
                    <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        Kembali ke Daftar Pengumuman
                    </a>
                </footer>
            </article>

            <aside aria-label="Pengumuman terkait" class="lg:col-span-4 bg-surface-container-lowest rounded-md border border-outline-variant p-lg flex flex-col gap-md">
                <h2 class="font-headline text-headline-md text-primary border-b border-outline-variant pb-sm">Pengumuman Lainnya</h2>
                <ul class="divide-y divide-outline-variant flex flex-col">
                    @foreach ($related as $item)
                        <li class="py-md first:pt-0 last:pb-0 flex flex-col gap-xs">
                            <span class="font-label text-label-sm text-secondary tabular-nums">{{ $item['date'] }}</span>
                            <a href="{{ route('pengumuman.show', $item['slug']) }}" class="font-title text-title-md text-on-surface hover:text-primary transition-colors">{{ $item['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </main>
</x-public-layout>
