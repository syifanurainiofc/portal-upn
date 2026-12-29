<x-public-layout title="Dashboard Admin">
    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
            <div class="flex flex-col gap-sm sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col gap-xs">
                    <span class="font-label text-label-md text-secondary uppercase tracking-wider">Portal Admin</span>
                    <h1 class="font-headline text-headline-lg text-primary">Dashboard</h1>
                    <p class="font-body text-body-md text-on-surface-variant">Masuk sebagai <strong class="text-on-surface">{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }}).</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-xs px-md py-sm rounded border border-outline-variant bg-surface-container-lowest text-primary hover:border-primary font-label text-label-md transition-colors">
                        Keluar
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-lg">
                    <h2 class="font-title text-title-lg text-primary">Konten</h2>
                    <p class="font-body text-body-md text-on-surface-variant mt-xs">Kelola berita, pengumuman, dan konten portal sesuai hak akses.</p>
                </div>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="bg-surface-container-lowest border border-outline-variant rounded-md p-lg hover:border-primary transition-colors">
                        <h2 class="font-title text-title-lg text-primary">Manajemen Pengguna</h2>
                        <p class="font-body text-body-md text-on-surface-variant mt-xs">Kelola akun admin dan editor.</p>
                    </a>
                @endif
            </div>
        </div>
    </section>
</x-public-layout>
