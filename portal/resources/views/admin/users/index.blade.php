<x-admin-index title="Manajemen Pengguna" description="Kelola akun admin dan editor portal." createRoute="admin.users.create" createLabel="Tambah Pengguna" searchRoute="admin.users.index" :query="$query" :headers="['Nama', 'Email', 'Role', 'Bergabung']" :items="$users">
    @foreach ($users as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->name }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->email }}</td>
            <td class="px-5 py-3 align-middle font-label text-label-sm text-on-surface-variant uppercase">{{ $item->role }}</td>
            <td class="px-5 py-3 align-middle whitespace-nowrap font-body text-body-sm text-outline">{{ $item->created_at?->format('d M Y') }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.users.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

