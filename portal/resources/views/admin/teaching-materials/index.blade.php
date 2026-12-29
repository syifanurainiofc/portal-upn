<x-admin-index title="Repositori Perangkat Ajar" description="Kelola perangkat ajar, berkas unduhan, dan status publikasi." createRoute="admin.teaching-materials.create" createLabel="Tambah Perangkat Ajar" searchRoute="admin.teaching-materials.index" :query="$query" :headers="['Judul', 'Program Studi', 'Jenjang', 'Berkas', 'Status', 'Unduhan']" :items="$materials">
    <x-slot:filters>
        <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-700">Program Studi</span>
            <select name="program_studi" class="h-10 rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container">
                <option value="">Semua Prodi</option>
                @foreach ($programs as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) $studyProgramId === (string) $prodi->id)>{{ $prodi->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-700">Jenjang</span>
            <select name="jenjang" class="h-10 rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container">
                <option value="">Semua Jenjang</option>
                @foreach ($levels as $lvl)
                    <option value="{{ $lvl }}" @selected($level === $lvl)>{{ $lvl }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-700">Publikasi</span>
            <select name="publikasi" class="h-10 rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container">
                <option value="">Semua</option>
                <option value="1" @selected($published === '1')>Terpublikasi</option>
                <option value="0" @selected($published === '0')>Draf</option>
            </select>
        </label>
    </x-slot:filters>
    @foreach ($materials as $item)
        <tr>
            <td class="px-5 py-3 align-middle font-title text-title-md text-on-surface">{{ $item->title }}<p class="font-mono text-mono-sm text-outline">{{ $item->slug }}</p></td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->program_studi ?: '-' }}</td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant">{{ $item->level ?: '-' }}</td>
            <td class="px-5 py-3 align-middle font-mono text-mono-sm text-outline">{{ $item->file_type_label }} Â· {{ $item->file_size }}</td>
            <td class="px-5 py-3 align-middle">
                <span @class(['px-sm py-xs rounded-full font-label text-label-sm', 'bg-success-container text-on-success-container' => $item->is_published, 'bg-warning-container text-on-warning-container' => ! $item->is_published])>
                    {{ $item->is_published ? 'Terpublikasi' : 'Draf' }}
                </span>
            </td>
            <td class="px-5 py-3 align-middle font-body text-body-md text-on-surface-variant tabular-nums">{{ number_format($item->download_count, 0, ',', '.') }}</td>
            <td class="px-5 py-3 align-middle text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-xs">
                            <a href="{{ route('admin.teaching-materials.edit', $item) }}" class="px-sm py-xs rounded border border-outline-variant font-label text-label-sm text-primary hover:border-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.teaching-materials.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-sm py-xs rounded border border-error/40 font-label text-label-sm text-error hover:bg-error-container">Hapus</button>
                            </form>
                        </div>
                    </td>
        </tr>
    @endforeach
</x-admin-index>

