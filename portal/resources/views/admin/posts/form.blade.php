@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Berita / Pengumuman' : 'Tambah Berita / Pengumuman'" :action="$isEdit ? route('admin.posts.update', $item) : route('admin.posts.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.posts.index" :hasFile="true">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Jenis</span>
            <select name="type" required class="{{ $inputClass }}">
                <option value="berita" @selected(old('type', $item?->type) === 'berita')>Berita</option>
                <option value="pengumuman" @selected(old('type', $item?->type) === 'pengumuman')>Pengumuman</option>
            </select>
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Kategori</span>
            <input type="text" name="category" list="post-categories" value="{{ old('category', $item?->category) }}" required class="{{ $inputClass }}">
            <datalist id="post-categories">
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}"></option>
                @endforeach
            </datalist>
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Slug (opsional, otomatis dari judul)</span>
            <input type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}" placeholder="slug-unik">
        </label>
    </div>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Judul</span>
        <input type="text" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}">
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Ringkasan (Excerpt)</span>
        <textarea name="excerpt" rows="2" class="{{ $inputClass }}">{{ old('excerpt', $item?->excerpt) }}</textarea>
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Konten</span>
        <textarea name="content" rows="10" required class="{{ $inputClass }}">{{ old('content', $item?->content) }}</textarea>
    </label>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Gambar (JPG/PNG/WebP, maks. 2 MB)</span>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
            @if ($item?->image_path)
                <img src="{{ AppSupportMedia::url($item->image_path) }}" alt="Gambar saat ini" class="mt-xs w-32 h-20 object-cover rounded border border-outline-variant">
            @endif
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Caption Gambar</span>
            <textarea name="caption" rows="3" class="{{ $inputClass }}">{{ old('caption', $item?->caption) }}</textarea>
        </label>
    </div>

    <label class="inline-flex items-center gap-sm font-body text-body-md text-on-surface">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item?->published_at !== null)) class="rounded border-outline-variant text-primary">
        Publikasikan sekarang
    </label>
</x-admin-form>
