<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title . ' - Portal Admin UPN' : 'Portal Admin UPN' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body min-h-screen flex flex-col">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="flex w-full shrink-0 flex-col bg-primary text-on-primary lg:sticky lg:top-0 lg:h-screen lg:w-72">
            <div class="p-lg border-b border-outline/30 flex items-center gap-sm">
                <span class="w-10 h-10 rounded bg-gold-accent text-on-gold-accent flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">account_balance</span>
                </span>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md leading-tight">Portal Admin UPN</span>
                    <span class="font-label text-label-sm text-primary-container">Universitas Pendidikan Nusantara</span>
                </div>
            </div>

            @php
                $menu = [
                    ['label' => 'Berita & Pengumuman', 'route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'icon' => 'article'],
                ];

                if (auth()->user()?->isAdmin()) {
                    $menu = array_merge([
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard'],
                    ], $menu, [
                        ['label' => 'Perangkat Ajar', 'route' => 'admin.teaching-materials.index', 'pattern' => 'admin.teaching-materials.*', 'icon' => 'folder_shared'],
                        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'icon' => 'school'],
                        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'icon' => 'apartment'],
                        ['label' => 'Halaman Statis', 'route' => 'admin.pages.index', 'pattern' => 'admin.pages.*', 'icon' => 'description'],
                        ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'icon' => 'slideshow'],
                        ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'icon' => 'format_quote'],
                        ['label' => 'Tautan Sistem', 'route' => 'admin.site-links.index', 'pattern' => 'admin.site-links.*', 'icon' => 'link'],
                        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'group'],
                    ]);
                }

                $currentUser = auth()->user();
                $initials = collect(preg_split('/\s+/', trim((string) $currentUser?->name), -1, PREG_SPLIT_NO_EMPTY))
                    ->take(2)
                    ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
                    ->implode('');
            @endphp

            <nav aria-label="Navigasi admin" class="flex flex-row gap-1.5 overflow-x-auto p-md lg:flex-1 lg:flex-col lg:overflow-y-auto lg:overflow-x-hidden no-scrollbar">
                @foreach ($menu as $item)
                    <a href="{{ route($item['route']) }}"
                        @class([
                            'inline-flex items-center gap-3.5 rounded px-4 py-3 text-[15px] font-medium whitespace-nowrap',
                            'bg-gold-accent text-on-gold-accent' => request()->routeIs($item['pattern']),
                            'text-primary-container hover:bg-primary-hover hover:text-on-primary' => ! request()->routeIs($item['pattern']),
                        ])>
                        <span class="material-symbols-outlined h-6 w-6 shrink-0 text-[22px]" aria-hidden="true">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto shrink-0 border-t border-outline/30 p-md">
                <div class="mb-4 flex items-center gap-3 border-b border-outline/20 pb-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-accent font-label text-sm font-semibold text-on-gold-accent">
                        {{ $initials ?: 'U' }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-on-primary">{{ $currentUser?->name }}</p>
                        <p class="text-xs font-semibold uppercase tracking-wider text-primary-container">{{ $currentUser?->role }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-outline/40 px-4 py-2.5 text-[15px] font-medium text-on-primary hover:bg-primary-hover">
                        <span class="material-symbols-outlined h-6 w-6 text-[22px]" aria-hidden="true">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between gap-4 border-b border-outline-variant bg-surface-container-lowest px-md py-4 sm:px-xl">
                <div class="flex flex-col">
                    <span class="font-label text-label-sm uppercase tracking-wider text-secondary">Area Administrasi</span>
                    <span class="font-body text-body-md text-on-surface-variant">Kelola konten portal Universitas Pendidikan Nusantara</span>
                </div>
                <a href="{{ route('home') }}" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-lg border border-outline-variant bg-white px-4 text-sm font-medium text-slate-700 hover:bg-surface-container-low hover:text-primary">
                    <span class="material-symbols-outlined h-5 w-5 text-[20px]" aria-hidden="true">open_in_new</span>
                    <span class="hidden sm:inline">Lihat Situs Publik</span>
                    <span class="sm:hidden">Situs Publik</span>
                </a>
            </header>

            <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-lg px-md py-xl sm:px-xl">
                @if (session('status'))
                    <div class="rounded-lg border border-success/30 bg-success-container px-4 py-3 font-body text-body-md text-on-success-container">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
