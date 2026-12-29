@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profil', 'active' => request()->routeIs('profil')],
        ['label' => 'Program Studi', 'route' => 'program-studi.index', 'active' => request()->routeIs('program-studi.*')],
        ['label' => 'Fasilitas', 'route' => 'fasilitas.index', 'active' => request()->routeIs('fasilitas.*')],
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => request()->routeIs('berita.*', 'pengumuman.*')],
        ['label' => 'Perangkat Ajar', 'route' => 'perangkat-ajar.index', 'active' => request()->routeIs('perangkat-ajar.*')],
    ];
@endphp

<div class="bg-primary text-on-primary border-b border-primary-hover">
    <div class="max-w-7xl mx-auto px-md sm:px-xl py-sm flex flex-col gap-sm sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-x-lg gap-y-xs">
            <span class="font-body text-body-sm text-primary-container flex items-center gap-xs">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">mail</span>
                humas@upn.ac.id
            </span>
            <span class="font-body text-body-sm text-primary-container flex items-center gap-xs tabular-nums">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">call</span>
                (022) 201-4580
            </span>
        </div>
        <div class="flex flex-wrap items-center gap-md">
            <a href="#" class="font-label text-label-sm text-primary-container hover:text-gold-accent transition-colors duration-150 ease-state-change">SIAKAD</a>
            <span class="text-outline hidden sm:inline" aria-hidden="true">|</span>
            <a href="#" class="font-label text-label-sm text-primary-container hover:text-gold-accent transition-colors duration-150 ease-state-change">Admisi 2027</a>
            <span class="text-outline hidden sm:inline" aria-hidden="true">|</span>
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="font-label text-label-sm text-gold-accent hover:underline flex items-center gap-xs">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">admin_panel_settings</span>
                Portal Admin
            </a>
        </div>
    </div>
</div>

<header class="bg-surface-container-lowest border-b border-outline-variant sticky top-0 z-30 shadow-sm" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="max-w-7xl mx-auto px-md sm:px-xl py-md flex items-center justify-between gap-md">
        <a href="{{ route('home') }}" class="flex items-center gap-md shrink-0">
            <div class="w-11 h-11 rounded bg-primary text-gold-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">account_balance</span>
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-lg text-primary leading-tight">Universitas Pendidikan Nusantara</span>
                <span class="font-label text-label-sm text-on-surface-variant tracking-wide hidden sm:block">Unggul, Berkarakter, dan Inovatif</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-lg">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                    @class([
                        'font-label text-label-lg pb-xs transition-colors duration-150 ease-state-change',
                        'text-primary border-b-2 border-gold-accent' => $item['active'],
                        'text-on-surface-variant hover:text-primary' => ! $item['active'],
                    ])>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button type="button"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant text-primary hover:bg-surface-container-low transition-colors duration-150"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="mobile-nav"
            aria-label="Buka menu navigasi">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <div id="mobile-nav" class="lg:hidden border-t border-outline-variant bg-surface-container-lowest" x-show="open" x-cloak x-transition @click.outside="open = false">
        <nav aria-label="Navigasi utama seluler" class="max-w-7xl mx-auto px-md sm:px-xl py-md flex flex-col gap-xs">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                    @class([
                        'font-label text-label-lg px-md py-sm rounded transition-colors duration-150',
                        'bg-primary-container text-on-primary-container' => $item['active'],
                        'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' => ! $item['active'],
                    ])>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
