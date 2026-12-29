<x-admin-index title="Testimoni" description="Kelola kutipan alumni dan mitra di beranda." createRoute="admin.testimonials.create" createLabel="Tambah Testimoni" searchRoute="admin.testimonials.index" :query="$query" :headers="['Nama', 'Peran', 'Isi']" :items="$testimonials">
    @foreach ($testimonials as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->name }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->role ?: '-' }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->content, 90) }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.testimonials.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

