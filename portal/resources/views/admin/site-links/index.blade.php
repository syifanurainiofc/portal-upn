<x-admin-index title="Tautan Sistem Informasi" description="Kelola tautan sistem informasi pada footer portal." createRoute="admin.site-links.create" createLabel="Tambah Tautan" searchRoute="admin.site-links.index" :query="$query" :headers="['Urutan', 'Label', 'Kategori', 'URL']" :items="$links">
    @foreach ($links as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-body text-body-md text-primary tabular-nums">{{ $item->order }}</td>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->label }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->category }}</td>
            <td class="px-5 py-3 align-middle font-mono text-mono-sm text-outline">{{ $item->url }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.site-links.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.site-links.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

