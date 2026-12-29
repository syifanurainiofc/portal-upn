<x-admin-index title="Halaman Statis" description="Kelola sambutan pimpinan, visi-misi, dan sejarah." createRoute="admin.pages.create" createLabel="Tambah Halaman" searchRoute="admin.pages.index" :query="$query" :headers="['Key', 'Judul', 'Slug']" :items="$pages">
    @foreach ($pages as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-mono text-mono-sm text-secondary">{{ $item->key }}</td>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->title }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->slug }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.pages.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

