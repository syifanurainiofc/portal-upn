<x-public-layout title="Beranda">
    {{-- Hero Slider --}}
    @if ($slides->isNotEmpty())
    <section aria-label="Sorotan utama" class="relative bg-primary text-on-primary overflow-hidden" x-data="{ current: 0, slides: @js($slides) }">
        <div class="relative min-h-[480px] flex items-center">
            <img :src="slides[current].image_url" :alt="slides[current].title" class="absolute inset-0 w-full h-full object-cover opacity-35">
            <div class="relative z-10 max-w-7xl mx-auto px-md sm:px-xl py-xl lg:py-2xl w-full grid grid-cols-1 lg:grid-cols-12 gap-lg items-center">
                <div class="lg:col-span-8 flex flex-col gap-lg">
                    <div class="inline-flex items-center gap-sm self-start px-md py-xs rounded-full bg-gold-accent text-on-gold-accent">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                        <span class="font-label text-label-sm" x-text="slides[current].badge"></span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-primary text-balance" x-text="slides[current].title"></h1>
                    <p class="font-body text-body-lg text-primary-container max-w-prose" x-text="slides[current].description"></p>
                    <div class="flex flex-wrap items-center gap-md pt-sm">
                        <a :href="slides[current].primary_cta.url" class="inline-flex items-center justify-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent hover:bg-secondary-container transition-colors duration-150 ease-state-change">
                            <span class="font-label text-label-lg" x-text="slides[current].primary_cta.label"></span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a :href="slides[current].secondary_cta.url" class="inline-flex items-center justify-center gap-sm px-lg py-sm rounded border border-on-primary text-on-primary hover:bg-primary-hover transition-colors duration-150 ease-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">folder_open</span>
                            <span class="font-label text-label-lg" x-text="slides[current].secondary_cta.label"></span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 flex flex-col items-end justify-end gap-md self-end">
                    <div class="bg-primary-hover/90 border border-outline/40 rounded-md p-lg w-full flex flex-col gap-sm">
                        <span class="font-label text-label-sm text-gold-accent uppercase tracking-wider">Sorotan Kampus</span>
                        <p class="font-title text-title-md text-on-primary" x-text="slides[current].side_caption"></p>
                        <div class="flex items-center justify-between pt-sm border-t border-outline/30">
                            <div class="flex items-center gap-sm">
                                <template x-for="(slide, index) in slides" :key="index">
                                    <button type="button" @click="current = index" :aria-label="'Slide ' + (index + 1)"
                                        :class="index === current ? 'w-6 h-2 rounded-full bg-gold-accent' : 'w-2 h-2 rounded-full bg-primary-container/50 hover:bg-gold-accent'"
                                        class="transition-colors duration-150"></button>
                                </template>
                            </div>
                            <div class="flex items-center gap-xs">
                                <button type="button" @click="current = (current - 1 + slides.length) % slides.length" aria-label="Slide sebelumnya" class="w-8 h-8 rounded bg-primary text-on-primary hover:bg-gold-accent hover:text-on-gold-accent flex items-center justify-center transition-colors duration-150">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                                </button>
                                <button type="button" @click="current = (current + 1) % slides.length" aria-label="Slide berikutnya" class="w-8 h-8 rounded bg-primary text-on-primary hover:bg-gold-accent hover:text-on-gold-accent flex items-center justify-center transition-colors duration-150">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Sambutan Pimpinan --}}
    <section class="py-xl lg:py-2xl bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-md sm:px-xl grid grid-cols-1 lg:grid-cols-12 gap-lg items-center">
            <div class="lg:col-span-4">
                <div class="rounded-md overflow-hidden border border-outline-variant shadow-sm bg-surface-container-low">
                    <img src="{{ $pimpinan['image_url'] }}" alt="{{ $pimpinan['name'] }}, {{ $pimpinan['role'] }}" class="w-full h-96 object-cover object-top">
                    <div class="bg-primary text-on-primary p-md">
                        <p class="font-title text-title-md text-on-primary">{{ $pimpinan['name'] }}</p>
                        <p class="font-body text-body-sm text-gold-accent">{{ $pimpinan['role'] }}</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-md">
                <div class="flex items-center gap-sm">
                    <span class="w-8 h-1 bg-gold-accent rounded-full"></span>
                    <span class="font-label text-label-md text-secondary uppercase tracking-wider">Sambutan Pimpinan</span>
                </div>
                <h2 class="font-headline text-headline-lg text-primary text-balance">{{ $pimpinan['title'] }}</h2>
                <p class="font-body text-body-lg text-on-surface-variant">{{ $pimpinan['quote'] }}</p>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose">{{ $pimpinan['body'] }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-lg pt-md border-t border-outline-variant">
                    @foreach ($pimpinan['stats'] as $stat)
                        <div class="flex flex-col">
                            <span class="font-headline text-headline-md text-primary tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Perangkat Ajar Unggulan --}}
    <section class="py-xl lg:py-2xl bg-primary text-on-primary">
        <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
            <div class="flex flex-col gap-md md:flex-row md:items-end md:justify-between">
                <x-section-heading eyebrow="Repositori Terbuka" title="Perangkat Ajar Unggulan" description="Modul ajar, RPP, dan bahan tayang terkurasi hasil karya dosen dan mahasiswa program studi kependidikan UPN." :light="true" />
                <a href="{{ route('perangkat-ajar.index') }}" class="inline-flex items-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent hover:bg-secondary-container transition-colors duration-150 shrink-0 self-start md:self-auto">
                    <span class="font-label text-label-lg">Lihat Semua Repositori</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($perangkatAjar as $material)
                    <x-material-card :material="$material" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
            <div class="lg:col-span-8 flex flex-col gap-lg">
                <div class="flex items-end justify-between gap-md border-b border-outline-variant pb-md">
                    <div class="flex flex-col gap-xs">
                        <span class="font-label text-label-md text-secondary uppercase tracking-wider">Kabar Kampus</span>
                        <h2 class="font-headline text-headline-lg text-primary">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('berita.index') }}" class="font-label text-label-lg text-primary hover:text-secondary flex items-center gap-xs transition-colors">
                        Semua Berita
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                    @foreach ($berita as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>
            </div>

            <aside aria-label="Pengumuman resmi" class="lg:col-span-4 bg-surface-container-lowest rounded-md border border-outline-variant p-lg flex flex-col gap-md">
                <div class="flex items-center justify-between border-b border-outline-variant pb-md">
                    <div class="flex items-center gap-sm">
                        <span class="material-symbols-outlined text-title-lg text-gold-accent" aria-hidden="true">campaign</span>
                        <h2 class="font-headline text-headline-md text-primary">Pengumuman</h2>
                    </div>
                    <span class="inline-flex items-center justify-center px-sm py-xs rounded-full bg-primary-container text-on-primary-container">
                        <span class="font-label text-label-sm tabular-nums">{{ count($pengumuman) }}</span>
                    </span>
                </div>
                <ul class="divide-y divide-outline-variant flex flex-col">
                    @foreach ($pengumuman as $item)
                        <li class="py-md first:pt-0 last:pb-0 flex flex-col gap-xs">
                            <span class="font-label text-label-sm text-secondary tabular-nums">{{ $item['date'] }}</span>
                            <a href="{{ route('pengumuman.show', $item['slug']) }}" class="font-title text-title-md text-on-surface hover:text-primary transition-colors duration-150">
                                {{ $item['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="py-xl lg:py-2xl bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
            <x-section-heading eyebrow="Pilihan Akademik" title="Program Studi Unggulan" description="Kurikulum terakreditasi unggul yang dirancang untuk menjawab kebutuhan dunia pendidikan modern." />
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($programStudi as $prodi)
                    <a href="{{ route('program-studi.show', $prodi['slug']) }}" class="bg-surface rounded-md border border-outline-variant p-lg hover:border-primary hover:shadow-sm transition-colors duration-150 flex flex-col gap-sm h-full">
                        <div class="flex items-center justify-between gap-sm">
                            <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">{{ $prodi['icon'] }}</span>
                            <span @class([
                                'px-sm py-xs rounded-full font-label text-label-sm',
                                'bg-success-container text-on-success-container' => $prodi['accreditation'] === 'Akreditasi Unggul',
                                'bg-primary-container text-on-primary-container' => $prodi['accreditation'] !== 'Akreditasi Unggul',
                            ])>{{ $prodi['accreditation'] }}</span>
                        </div>
                        <h3 class="font-title text-title-lg text-primary">{{ $prodi['name'] }}</h3>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $prodi['description'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas & Testimoni --}}
    <section id="fasilitas" class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
            <x-section-heading eyebrow="Sarana & Prasarana" title="Fasilitas Kampus Modern" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                @foreach ($fasilitas as $item)
                    <a href="{{ route('fasilitas.show', $item['slug']) }}" class="bg-surface-container-lowest rounded-md border border-outline-variant overflow-hidden flex flex-col hover:shadow-sm transition-shadow duration-150">
                        <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-64 object-cover" loading="lazy">
                        <div class="p-lg flex flex-col gap-xs">
                            <h3 class="font-title text-title-lg text-primary">{{ $item['name'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $item['description'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="pt-lg border-t border-outline-variant flex flex-col gap-lg">
                <x-section-heading eyebrow="Kata Mereka" title="Testimoni Alumni & Mitra" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                    @foreach ($testimoni as $item)
                        <blockquote class="bg-surface-container-lowest rounded-md border border-outline-variant p-xl flex flex-col justify-between gap-md">
                            <p class="font-body text-body-lg text-on-surface">{{ $item['quote'] }}</p>
                            <footer class="flex items-center gap-md pt-md border-t border-outline-variant">
                                <div @class([
                                    'w-10 h-10 rounded-full flex items-center justify-center font-title text-title-md shrink-0',
                                    'bg-primary text-on-primary' => $item['tone'] === 'primary',
                                    'bg-gold-accent text-on-gold-accent' => $item['tone'] === 'gold',
                                ])>{{ $item['initials'] }}</div>
                                <div>
                                    <p class="font-title text-title-md text-primary">{{ $item['name'] }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">{{ $item['role'] }}</p>
                                </div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
