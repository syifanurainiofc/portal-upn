<x-admin-index title="Fasilitas Kampus" description="Kelola fasilitas yang ditampilkan di halaman publik." createRoute="admin.facilities.create" createLabel="Tambah Fasilitas" searchRoute="admin.facilities.index" :query="$query" :headers="['Nama', 'Slug', 'Deskripsi']" :items="$facilities">
    @foreach ($facilities as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->name }}</td>
            <td class="px-5 py-3 align-middle font-mono text-mono-sm text-outline">{{ $item->slug }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->description, 80) }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.facilities.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.facilities.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

