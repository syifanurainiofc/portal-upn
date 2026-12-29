<x-public-layout title="Program Studi">
    <x-page-header title="Program Studi" subtitle="Program studi terakreditasi yang menyiapkan pendidik dan inovator pembelajaran untuk berbagai jenjang pendidikan." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Program Studi'],
    ]" />

    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
            <x-section-heading eyebrow="Pilihan Akademik" title="Daftar Program Studi" description="Temukan program studi yang sesuai dengan minat dan tujuan karier Anda di bidang kependidikan." />
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($programs as $prodi)
                    <a href="{{ route('program-studi.show', $prodi['slug']) }}" class="bg-surface-container-lowest rounded-md border border-outline-variant p-lg hover:border-primary hover:shadow-sm transition-colors duration-150 flex flex-col gap-sm h-full">
                        <div class="flex items-center justify-between gap-sm">
                            <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">{{ $prodi['icon'] }}</span>
                            <span @class([
                                'px-sm py-xs rounded-full font-label text-label-sm',
                                'bg-success-container text-on-success-container' => $prodi['accreditation'] === 'Akreditasi Unggul',
                                'bg-primary-container text-on-primary-container' => $prodi['accreditation'] !== 'Akreditasi Unggul',
                            ])>{{ $prodi['accreditation'] }}</span>
                        </div>
                        <p class="font-label text-label-sm text-secondary uppercase tracking-wider">{{ $prodi['faculty'] }}</p>
                        <h2 class="font-title text-title-lg text-primary">{{ $prodi['name'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $prodi['description'] }}</p>
                        <span class="mt-auto pt-sm font-label text-label-md text-primary inline-flex items-center gap-xs">
                            Lihat Detail
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-public-layout>
