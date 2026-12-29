<x-admin-index title="Berita & Pengumuman" description="Kelola berita dan pengumuman yang tampil di halaman publik." createRoute="admin.posts.create" createLabel="Tambah Konten" searchRoute="admin.posts.index" :query="$query" :headers="['Judul', 'Jenis', 'Kategori', 'Status', 'Tanggal']" :items="$posts">
    <x-slot:filters>
        <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-700">Jenis</span>
            <select name="type" class="h-10 rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container">
                <option value="">Semua Jenis</option>
                <option value="berita" @selected($type === 'berita')>Berita</option>
                <option value="pengumuman" @selected($type === 'pengumuman')>Pengumuman</option>
            </select>
        </label>
        <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-700">Kategori</span>
            <select name="category" class="h-10 rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </label>
    </x-slot:filters>
    @foreach ($posts as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->title }}<p class="font-mono text-mono-sm text-outline">{{ $item->slug }}</p></td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant capitalize">{{ $item->type }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->category ?: '-' }}</td>
            <td class="px-5 py-3 align-middle">
                <span @class(['px-sm py-xs rounded-full font-label text-label-sm', 'bg-success-container text-on-success-container' => $item->published_at !== null, 'bg-warning-container text-on-warning-container' => $item->published_at === null])>
                    {{ $item->published_at ? 'Terpublikasi' : 'Draf' }}
                </span>
            </td>
            <td class="px-5 py-3 align-middle whitespace-nowrap font-body text-body-sm text-outline">{{ $item->date ?: '-' }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.posts.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

