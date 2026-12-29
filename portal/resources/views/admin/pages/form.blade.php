@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Halaman Statis' : 'Tambah Halaman Statis'" :action="$isEdit ? route('admin.pages.update', $item) : route('admin.pages.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.pages.index" :hasFile="true">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Key (mis. sambutan-pimpinan, visi-misi)</span>
            <input type="text" name="key" value="{{ old('key', $item?->key) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Judul</span>
            <input type="text" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Slug (opsional)</span>
            <input type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}">
        </label>
    </div>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Konten</span>
        <textarea name="content" rows="10" required class="{{ $inputClass }}">{{ old('content', $item?->content) }}</textarea>
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Gambar (opsional)</span>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
        @if ($item?->image_path)
            <img src="{{ AppSupportMedia::url($item->image_path) }}" alt="Gambar saat ini" class="mt-xs w-32 h-20 object-cover rounded border border-outline-variant">
        @endif
    </label>
</x-admin-form>
