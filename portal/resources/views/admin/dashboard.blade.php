<x-admin-layout title="Dashboard Admin">
    <div class="flex flex-col gap-xs">
        <span class="font-label text-label-md text-secondary uppercase tracking-wider">Ringkasan Portal</span>
        <h1 class="font-headline text-headline-lg text-primary">Dashboard</h1>
        <p class="font-body text-body-md text-on-surface-variant">Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan konten portal UPN.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg">
        @foreach ([
            ['label' => 'Berita', 'value' => $stats['berita'], 'icon' => 'article', 'route' => 'admin.posts.index'],
            ['label' => 'Pengumuman', 'value' => $stats['pengumuman'], 'icon' => 'campaign', 'route' => 'admin.posts.index'],
            ['label' => 'Program Studi', 'value' => $stats['program_studi'], 'icon' => 'school', 'route' => 'admin.study-programs.index'],
            ['label' => 'Perangkat Ajar', 'value' => $stats['perangkat_ajar'], 'icon' => 'folder_shared', 'route' => 'admin.teaching-materials.index'],
            ['label' => 'Total Unduhan', 'value' => $stats['total_unduhan'], 'icon' => 'download', 'route' => 'admin.teaching-materials.index'],
            ['label' => 'Halaman Statis', 'value' => \App\Models\Page::query()->count(), 'icon' => 'description', 'route' => 'admin.pages.index'],
        ] as $card)
            @if (auth()->user()->isAdmin() || in_array($card['route'], ['admin.posts.index'], true))
                <a href="{{ route($card['route'], $card['route'] === 'admin.posts.index' && $card['label'] === 'Pengumuman' ? ['type' => 'pengumuman'] : []) }}"
                    class="bg-surface-container-lowest border border-outline-variant rounded-md p-lg hover:border-primary transition-colors flex items-center justify-between gap-md">
                    <div class="flex flex-col gap-xs">
                        <span class="font-label text-label-md text-secondary uppercase tracking-wider">{{ $card['label'] }}</span>
                        <span class="font-headline text-headline-md text-primary tabular-nums">{{ number_format($card['value'], 0, ',', '.') }}</span>
                    </div>
                    <span class="material-symbols-outlined text-headline-md text-primary-container" aria-hidden="true">{{ $card['icon'] }}</span>
                </a>
            @endif
        @endforeach
    </div>
</x-admin-layout>
