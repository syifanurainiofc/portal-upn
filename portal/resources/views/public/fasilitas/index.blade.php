<x-public-layout title="Fasilitas">
    <x-page-header title="Fasilitas Kampus" subtitle="Sarana dan prasarana modern untuk mendukung kegiatan akademik, riset, dan pengembangan kompetensi pendidik." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Fasilitas'],
    ]" />

    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
            <x-section-heading eyebrow="Sarana & Prasarana" title="Fasilitas UPN" description="Lingkungan belajar yang dirancang untuk mendukung praktik, kolaborasi, dan literasi akademik." />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                @foreach ($facilities as $facility)
                    <a href="{{ route('fasilitas.show', $facility['slug']) }}" class="bg-surface-container-lowest rounded-md border border-outline-variant overflow-hidden flex flex-col hover:shadow-sm transition-shadow duration-150">
                        <img src="{{ asset($facility['image']) }}" alt="{{ $facility['name'] }}" class="w-full h-64 object-cover" loading="lazy">
                        <div class="p-lg flex flex-col gap-xs">
                            <h2 class="font-title text-title-lg text-primary">{{ $facility['name'] }}</h2>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $facility['description'] }}</p>
                            <span class="pt-sm font-label text-label-md text-primary inline-flex items-center gap-xs">
                                Lihat Detail
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-public-layout>
