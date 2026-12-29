@php
    $item = $item ?? $post ?? null;
    $isEdit = $item !== null;
    $inputClass = 'h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $textareaClass = 'w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $fileClass = 'block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface file:mr-3 file:rounded-md file:border-0 file:bg-surface-container-low file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-surface-container';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'text-sm font-medium text-slate-700';
@endphp
<x-admin-form
    :title="$isEdit ? 'Edit Berita / Pengumuman' : 'Tambah Berita / Pengumuman'"
    :description="$isEdit ? 'Perbarui informasi konten berita atau pengumuman yang sudah ada.' : 'Isi data berita atau pengumuman baru untuk ditampilkan di portal.'"
    :action="$isEdit ? route('admin.posts.update', $item) : route('admin.posts.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    cancelRoute="admin.posts.index"
    :hasFile="true"
    :submitLabel="$isEdit ? 'Perbarui' : 'Simpan'"
>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $labelClass }}">
            <label for="type" class="{{ $labelTextClass }}">Jenis <span class="text-error">*</span></label>
            <select id="type" name="type" required class="{{ $inputClass }}">
                <option value="berita" @selected(old('type', $item?->type ?? 'berita') === 'berita')>Berita</option>
                <option value="pengumuman" @selected(old('type', $item?->type) === 'pengumuman')>Pengumuman</option>
            </select>
            @error('type')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="category" class="{{ $labelTextClass }}">Kategori <span class="text-error">*</span></label>
            <input id="category" type="text" name="category" list="post-categories" value="{{ old('category', $item?->category) }}" required class="{{ $inputClass }}" placeholder="Pilih atau ketik kategori">
            <datalist id="post-categories">
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}"></option>
                @endforeach
            </datalist>
            @error('category')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="title" class="{{ $labelTextClass }}">Judul <span class="text-error">*</span></label>
            <input id="title" type="text" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}" placeholder="Masukkan judul berita atau pengumuman">
            @error('title')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="slug" class="{{ $labelTextClass }}">Slug <span class="font-normal text-on-surface-variant">(opsional, otomatis dari judul)</span></label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}" placeholder="contoh: judul-berita-kampus">
            @error('slug')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="excerpt" class="{{ $labelTextClass }}">Ringkasan (Excerpt)</label>
            <textarea id="excerpt" name="excerpt" rows="3" class="{{ $textareaClass }}" placeholder="Ringkasan singkat yang tampil di daftar berita/pengumuman">{{ old('excerpt', $item?->excerpt) }}</textarea>
            @error('excerpt')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="content" class="{{ $labelTextClass }}">Konten <span class="text-error">*</span></label>
            <textarea id="content" name="content" rows="12" required class="{{ $textareaClass }}" placeholder="Tulis isi lengkap berita atau pengumuman">{{ old('content', $item?->content) }}</textarea>
            @error('content')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="image" class="{{ $labelTextClass }}">Gambar Sampul <span class="font-normal text-on-surface-variant">(JPG/PNG/WebP, maks. 2 MB)</span></label>
            @if ($item?->image_path)
                <div class="mb-2 flex items-start gap-3">
                    <img src="{{ App\Support\Media::url($item->image_path) }}" alt="Gambar saat ini" class="h-24 w-36 rounded-lg border border-outline-variant object-cover">
                    <p class="pt-1 text-xs text-on-surface-variant">Gambar saat ini. Unggah file baru jika ingin mengganti.</p>
                </div>
            @endif
            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="{{ $fileClass }}">
            @error('image')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="caption" class="{{ $labelTextClass }}">Caption Gambar</label>
            <textarea id="caption" name="caption" rows="3" class="{{ $textareaClass }}" placeholder="Keterangan singkat untuk gambar (opsional)">{{ old('caption', $item?->caption) }}</textarea>
            @error('caption')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-3">
        <input id="is_published" type="checkbox" name="is_published" value="1" @checked(old('is_published', $item?->published_at !== null)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary-container">
        <label for="is_published" class="text-sm font-medium text-slate-700">Publikasikan sekarang</label>
    </div>
    @error('is_published')
        <p class="mt-1 text-xs text-error">{{ $message }}</p>
    @enderror
</x-admin-form>

