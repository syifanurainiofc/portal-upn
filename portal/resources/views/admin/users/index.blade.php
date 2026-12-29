<x-public-layout title="Manajemen Pengguna">
    <section class="py-xl lg:py-2xl bg-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-xl flex flex-col gap-lg">
            <div class="flex flex-col gap-xs">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Portal Admin</span>
                <h1 class="font-headline text-headline-lg text-primary">Manajemen Pengguna</h1>
                <p class="font-body text-body-md text-on-surface-variant">Daftar akun yang dapat mengakses area admin.</p>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[560px]">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama</th>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">Email</th>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-lg py-md font-body text-body-md text-on-surface">{{ $user->name }}</td>
                                <td class="px-lg py-md font-body text-body-md text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-lg py-md font-label text-label-sm text-on-surface-variant uppercase">{{ $user->role }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </section>
</x-public-layout>
