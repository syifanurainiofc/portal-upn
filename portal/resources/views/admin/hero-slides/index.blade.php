<x-admin-index title="Hero Slider" description="Kelola sorotan utama pada halaman beranda." createRoute="admin.hero-slides.create" createLabel="Tambah Slide" searchRoute="admin.hero-slides.index" :query="$query" :headers="['Urutan', 'Judul', 'Tombol', 'Subtitle']" :items="$slides">
    @foreach ($slides as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-body text-body-md text-primary tabular-nums">{{ $item->order }}</td>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->title }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->button_text ?: '-' }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->subtitle, 80) }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.hero-slides.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.hero-slides.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

