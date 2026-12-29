@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas'" :action="$isEdit ? route('admin.facilities.update', $item) : route('admin.facilities.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.facilities.index" :hasFile="true">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Nama Fasilitas</span>
            <input type="text" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Slug (opsional)</span>
            <input type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}">
        </label>
    </div>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Deskripsi</span>
        <textarea name="description" rows="5" class="{{ $inputClass }}">{{ old('description', $item?->description) }}</textarea>
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Gambar (opsional)</span>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
        @if ($item?->image_path)
            <img src="{{ AppSupportMedia::url($item->image_path) }}" alt="Gambar saat ini" class="mt-xs w-32 h-20 object-cover rounded border border-outline-variant">
        @endif
    </label>
</x-admin-form>
