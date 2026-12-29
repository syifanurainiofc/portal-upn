<x-admin-index title="Program Studi" description="Kelola daftar program studi pada halaman publik." createRoute="admin.study-programs.create" createLabel="Tambah Program Studi" searchRoute="admin.study-programs.index" :query="$query" :headers="['Nama', 'Jenjang', 'Fakultas', 'Akreditasi']" :items="$programs">
    @foreach ($programs as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->name }}<p class="font-mono text-mono-sm text-outline">{{ $item->slug }}</p></td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->degree ?: '-' }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->faculty }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->accreditation }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.study-programs.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.study-programs.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

