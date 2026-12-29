<x-public-layout title="Masuk">
    <section class="py-xl lg:py-2xl bg-surface">
        <div class="w-full flex justify-center px-md sm:px-xl">
            <div class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-md p-lg shadow-sm">
                <div class="flex flex-col gap-xs mb-lg">
                    <span class="font-label text-label-md text-secondary uppercase tracking-wider">Portal Admin</span>
                    <h1 class="font-headline text-headline-md text-primary">Masuk ke Akun</h1>
                    <p class="font-body text-body-md text-on-surface-variant">Gunakan akun admin atau editor untuk mengelola konten portal.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-md rounded border border-error/30 bg-error-container px-md py-sm text-on-error-container font-body text-body-md">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-md">
                    @csrf
                    <label class="flex flex-col gap-xs">
                        <span class="font-label text-label-md text-on-surface">Email</span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none">
                    </label>

                    <label class="flex flex-col gap-xs">
                        <span class="font-label text-label-md text-on-surface">Password</span>
                        <input type="password" name="password" required autocomplete="current-password" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none">
                    </label>

                    <label class="inline-flex items-center gap-sm font-body text-body-md text-on-surface-variant">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-outline-variant text-primary focus:ring-primary-container">
                        Ingat saya
                    </label>

                    <button type="submit" class="inline-flex items-center justify-center gap-xs px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors duration-150">
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-public-layout>
