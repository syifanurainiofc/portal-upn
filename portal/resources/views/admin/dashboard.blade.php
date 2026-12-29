<x-admin-layout title="Dashboard Admin">
    <div class="flex flex-col gap-1">
        <span class="font-label text-label-md uppercase tracking-wider text-secondary">Ringkasan Portal</span>
        <h1 class="font-headline text-headline-lg text-primary">Dashboard</h1>
        <p class="font-body text-body-md text-on-surface-variant">Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan konten portal UPN.</p>
    </div>

    <div class="grid grid-cols-1 gap-lg sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            ['label' => 'Berita', 'value' => $stats['berita'], 'icon' => 'article', 'route' => 'admin.posts.index', 'params' => []],
            ['label' => 'Pengumuman', 'value' => $stats['pengumuman'], 'icon' => 'campaign', 'route' => 'admin.posts.index', 'params' => ['type' => 'pengumuman']],
            ['label' => 'Program Studi', 'value' => $stats['program_studi'], 'icon' => 'school', 'route' => 'admin.study-programs.index', 'params' => [], 'admin' => true],
            ['label' => 'Perangkat Ajar', 'value' => $stats['perangkat_ajar'], 'icon' => 'folder_shared', 'route' => 'admin.teaching-materials.index', 'params' => [], 'admin' => true],
            ['label' => 'Total Unduhan', 'value' => $stats['total_unduhan'], 'icon' => 'download', 'route' => 'admin.teaching-materials.index', 'params' => [], 'admin' => true],
            ['label' => 'Halaman Statis', 'value' => $stats['halaman_statis'], 'icon' => 'description', 'route' => 'admin.pages.index', 'params' => [], 'admin' => true],
        ] as $card)
            @continue(($card['admin'] ?? false) && ! auth()->user()->isAdmin())
            <a href="{{ route($card['route'], $card['params']) }}"
                class="flex items-center justify-between gap-md rounded-md border border-outline-variant bg-surface-container-lowest p-lg hover:border-primary">
                <div class="flex flex-col gap-xs">
                    <span class="font-label text-label-md uppercase tracking-wider text-secondary">{{ $card['label'] }}</span>
                    <span class="font-headline text-headline-md tabular-nums text-primary">{{ number_format($card['value'], 0, ',', '.') }}</span>
                </div>
                <span class="material-symbols-outlined text-headline-md text-primary-container" aria-hidden="true">{{ $card['icon'] }}</span>
            </a>
        @endforeach
    </div>

    <section class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-headline text-headline-sm text-primary">Aksi Cepat</h2>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.posts.create') }}" class="inline-flex h-11 items-center gap-2 rounded-lg bg-primary px-5 text-sm font-semibold text-on-primary hover:bg-primary-hover">
                <span class="material-symbols-outlined h-5 w-5 text-[20px]" aria-hidden="true">add</span>
                Tambah Berita / Pengumuman
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.teaching-materials.create') }}" class="inline-flex h-11 items-center gap-2 rounded-lg border border-outline-variant bg-white px-5 text-sm font-semibold text-slate-700 hover:bg-surface-container-low hover:text-primary">
                    <span class="material-symbols-outlined h-5 w-5 text-[20px]" aria-hidden="true">upload_file</span>
                    Upload Perangkat Ajar
                </a>
                <a href="{{ route('admin.study-programs.index') }}" class="inline-flex h-11 items-center gap-2 rounded-lg border border-outline-variant bg-white px-5 text-sm font-semibold text-slate-700 hover:bg-surface-container-low hover:text-primary">
                    <span class="material-symbols-outlined h-5 w-5 text-[20px]" aria-hidden="true">school</span>
                    Kelola Program Studi
                </a>
            @endif
        </div>
    </section>

    <div class="grid grid-cols-1 gap-lg lg:grid-cols-2">
        <section class="rounded-xl border border-outline-variant bg-white shadow-sm">
            <div class="flex items-center justify-between gap-4 border-b border-outline-variant px-5 py-4">
                <div>
                    <h2 class="font-title text-title-lg text-primary">Berita &amp; Pengumuman Terbaru</h2>
                    <p class="font-body text-body-sm text-on-surface-variant">5 konten terbaru yang tersimpan.</p>
                </div>
                <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:underline">
                    Lihat Semua
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="divide-y divide-outline-variant">
                @forelse ($recentPosts as $post)
                    <div class="flex items-start justify-between gap-4 px-5 py-4">
                        <div class="min-w-0">
                            <p class="truncate font-title text-title-md text-on-surface">{{ $post->title }}</p>
                            <p class="mt-1 font-body text-body-sm text-on-surface-variant">
                                <span class="capitalize">{{ $post->type }}</span>
                                @if ($post->category)
                                    <span class="mx-1">&bull;</span>{{ $post->category }}
                                @endif
                            </p>
                        </div>
                        <div class="shrink-0 text-right">
                            <span @class([
                                'inline-flex rounded-full px-2.5 py-1 font-label text-label-sm',
                                'bg-success-container text-on-success-container' => $post->published_at !== null,
                                'bg-warning-container text-on-warning-container' => $post->published_at === null,
                            ])>
                                {{ $post->published_at ? 'Terpublikasi' : 'Draf' }}
                            </span>
                            <p class="mt-2 whitespace-nowrap font-body text-body-sm text-outline">{{ $post->date ?: '-' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada berita atau pengumuman.</p>
                @endforelse
            </div>
        </section>

        @if (auth()->user()->isAdmin())
            <section class="rounded-xl border border-outline-variant bg-white shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b border-outline-variant px-5 py-4">
                    <div>
                        <h2 class="font-title text-title-lg text-primary">Perangkat Ajar Terpopuler</h2>
                        <p class="font-body text-body-sm text-on-surface-variant">5 perangkat ajar dengan unduhan terbanyak.</p>
                    </div>
                    <a href="{{ route('admin.teaching-materials.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:underline">
                        Lihat Semua
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
                <div class="divide-y divide-outline-variant">
                    @forelse ($topMaterials as $material)
                        <div class="flex items-start justify-between gap-4 px-5 py-4">
                            <div class="min-w-0">
                                <p class="truncate font-title text-title-md text-on-surface">{{ $material->title }}</p>
                                <p class="mt-1 font-body text-body-sm text-on-surface-variant">
                                    {{ $material->studyProgram?->name ?? '-' }}
                                    @if ($material->level)
                                        <span class="mx-1">&bull;</span>{{ $material->level }}
                                    @endif
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="font-title text-title-md tabular-nums text-primary">{{ number_format($material->download_count, 0, ',', '.') }}</p>
                                <p class="mt-1 font-body text-body-sm text-outline">unduhan</p>
                            </div>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada perangkat ajar.</p>
                    @endforelse
                </div>
            </section>
        @endif
    </div>
</x-admin-layout>


