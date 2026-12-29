<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title . ' — Portal Admin UPN' : 'Portal Admin UPN' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body min-h-screen flex flex-col">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-64 bg-primary text-on-primary shrink-0 flex flex-col">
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
            @endphp

            <nav aria-label="Navigasi admin" class="p-md flex flex-row lg:flex-col gap-xs overflow-x-auto lg:overflow-visible">
                @foreach ($menu as $item)
                    <a href="{{ route($item['route']) }}"
                        @class([
                            'inline-flex items-center gap-sm px-md py-sm rounded font-label text-label-md whitespace-nowrap transition-colors',
                            'bg-gold-accent text-on-gold-accent' => request()->routeIs($item['pattern']),
                            'text-primary-container hover:bg-primary-hover hover:text-on-primary' => ! request()->routeIs($item['pattern']),
                        ])>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto p-md border-t border-outline/30 flex flex-col gap-sm">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-xs font-label text-label-sm text-primary-container hover:text-gold-accent">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">public</span>
                    Lihat Situs Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-xs px-md py-sm rounded border border-outline/40 font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-surface-container-lowest border-b border-outline-variant px-md sm:px-xl py-md flex items-center justify-between gap-md">
                <div class="flex flex-col">
                    <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Area Administrasi</span>
                    <span class="font-body text-body-md text-on-surface-variant">{{ auth()->user()?->name }} · <span class="uppercase">{{ auth()->user()?->role }}</span></span>
                </div>
                <span class="material-symbols-outlined text-primary" aria-hidden="true">admin_panel_settings</span>
            </header>

            <main class="flex-1 w-full max-w-7xl mx-auto px-md sm:px-xl py-xl flex flex-col gap-lg">
                @if (session('status'))
                    <div class="rounded border border-success/30 bg-success-container px-md py-sm font-body text-body-md text-on-success-container">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
