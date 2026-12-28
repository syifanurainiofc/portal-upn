<x-public-layout :title="$facility['name']">
    <x-page-header :title="$facility['name']" subtitle="Fasilitas pendukung kegiatan akademik dan pengembangan kompetensi civitas akademika UPN." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Fasilitas', 'url' => route('fasilitas.index')],
        ['label' => $facility['name']],
    ]" />

    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
            <article class="lg:col-span-8 bg-surface-container-lowest rounded-md border border-outline-variant overflow-hidden flex flex-col">
                <img src="{{ asset($facility['image']) }}" alt="{{ $facility['name'] }}" class="w-full h-80 object-cover">
                <div class="p-xl flex flex-col gap-md">
                    <h2 class="font-headline text-headline-md text-primary">Tentang Fasilitas</h2>
                    <p class="font-body text-body-lg text-on-surface-variant">{{ $facility['description'] }}</p>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $facility['detail'] }}</p>
                    <div class="pt-md border-t border-outline-variant">
                        <a href="{{ route('fasilitas.index') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-primary hover:underline">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                            Kembali ke Daftar Fasilitas
                        </a>
                    </div>
                </div>
            </article>

            <aside class="lg:col-span-4 bg-primary text-on-primary rounded-md p-lg flex flex-col gap-md">
                <span class="font-label text-label-sm text-gold-accent uppercase tracking-wider">Layanan Kampus</span>
                <h3 class="font-headline text-headline-md text-on-primary">Dukung Pembelajaran Anda</h3>
                <p class="font-body text-body-md text-primary-container">Fasilitas UPN dirancang untuk menunjang proses belajar, riset, dan praktik mengajar mahasiswa.</p>
                <a href="{{ route('program-studi.index') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-gold-accent hover:underline">
                    Lihat Program Studi
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </aside>
        </div>
    </section>
</x-public-layout>
