<x-public-layout :title="$program['name']">
    <x-page-header :title="$program['name']" :subtitle="$program['faculty']" :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Program Studi', 'url' => route('program-studi.index')],
        ['label' => $program['name']],
    ]" />

    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
            <article class="lg:col-span-8 bg-surface-container-lowest rounded-md border border-outline-variant p-xl flex flex-col gap-lg">
                <div class="flex flex-wrap items-center gap-sm">
                    <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">{{ $program['icon'] }}</span>
                    <span @class([
                        'px-sm py-xs rounded-full font-label text-label-sm',
                        'bg-success-container text-on-success-container' => $program['accreditation'] === 'Akreditasi Unggul',
                        'bg-primary-container text-on-primary-container' => $program['accreditation'] !== 'Akreditasi Unggul',
                    ])>{{ $program['accreditation'] }}</span>
                </div>
                <div class="flex flex-col gap-md">
                    <h2 class="font-headline text-headline-md text-primary">Profil Program Studi</h2>
                    <p class="font-body text-body-lg text-on-surface-variant">{{ $program['profile'] }}</p>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $program['description'] }}</p>
                </div>
                <div class="pt-md border-t border-outline-variant">
                    <a href="{{ route('program-studi.index') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        Kembali ke Daftar Program Studi
                    </a>
                </div>
            </article>

            <aside class="lg:col-span-4 bg-surface-container-lowest rounded-md border border-outline-variant p-lg flex flex-col gap-md">
                <h2 class="font-headline text-headline-sm text-primary border-b border-outline-variant pb-sm">Informasi</h2>
                <dl class="flex flex-col gap-md">
                    <div>
                        <dt class="font-label text-label-sm text-secondary uppercase tracking-wider">Jenjang</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $program['degree'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-sm text-secondary uppercase tracking-wider">Fakultas</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $program['faculty'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-sm text-secondary uppercase tracking-wider">Status Akreditasi</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $program['accreditation'] }}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </section>
</x-public-layout>
