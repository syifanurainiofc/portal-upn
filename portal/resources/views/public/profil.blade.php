<x-public-layout title="Profil">
    <x-page-header title="Profil Kampus" subtitle="Mengenal visi, misi, dan perjalanan Universitas Pendidikan Nusantara dalam memajukan pendidikan Indonesia." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Profil'],
    ]" />

    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
            <div class="lg:col-span-8 flex flex-col gap-lg">
                <article class="bg-surface-container-lowest rounded-md border border-outline-variant p-xl flex flex-col gap-md">
                    <div class="flex items-center gap-sm">
                        <span class="w-8 h-1 bg-gold-accent rounded-full"></span>
                        <span class="font-label text-label-md text-secondary uppercase tracking-wider">Visi</span>
                    </div>
                    <h2 class="font-headline text-headline-md text-primary">Visi Universitas</h2>
                    <p class="font-body text-body-lg text-on-surface-variant">{{ $profil['visi'] }}</p>
                </article>

                <article class="bg-surface-container-lowest rounded-md border border-outline-variant p-xl flex flex-col gap-md">
                    <div class="flex items-center gap-sm">
                        <span class="w-8 h-1 bg-gold-accent rounded-full"></span>
                        <span class="font-label text-label-md text-secondary uppercase tracking-wider">Misi</span>
                    </div>
                    <h2 class="font-headline text-headline-md text-primary">Misi Universitas</h2>
                    <ul class="flex flex-col gap-sm">
                        @foreach ($profil['misi'] as $index => $misi)
                            <li class="flex gap-md">
                                <span class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container font-label text-label-md flex items-center justify-center shrink-0 tabular-nums">{{ $index + 1 }}</span>
                                <p class="font-body text-body-lg text-on-surface-variant pt-xs">{{ $misi }}</p>
                            </li>
                        @endforeach
                    </ul>
                </article>

                <article class="bg-surface-container-lowest rounded-md border border-outline-variant p-xl flex flex-col gap-md">
                    <div class="flex items-center gap-sm">
                        <span class="w-8 h-1 bg-gold-accent rounded-full"></span>
                        <span class="font-label text-label-md text-secondary uppercase tracking-wider">Sejarah</span>
                    </div>
                    <h2 class="font-headline text-headline-md text-primary">Sejarah Singkat</h2>
                    <div class="flex flex-col gap-md">
                        @foreach ($profil['sejarah'] as $paragraf)
                            <p class="font-body text-body-lg text-on-surface-variant">{{ $paragraf }}</p>
                        @endforeach
                    </div>
                </article>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-lg">
                <div class="bg-primary text-on-primary rounded-md p-xl flex flex-col gap-md">
                    <span class="font-label text-label-sm text-gold-accent uppercase tracking-wider">Identitas Kampus</span>
                    <h3 class="font-headline text-headline-md text-on-primary">Universitas Pendidikan Nusantara</h3>
                    <p class="font-body text-body-md text-primary-container">Lembaga pendidikan tinggi yang berfokus pada pengembangan ilmu kependidikan, riset pembelajaran, dan pengabdian kepada masyarakat.</p>
                    <a href="{{ route('program-studi.index') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-gold-accent hover:underline">
                        Lihat Program Studi
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </aside>
        </div>
    </section>
</x-public-layout>
