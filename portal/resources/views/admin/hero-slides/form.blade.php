@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Hero Slide' : 'Tambah Hero Slide'" :action="$isEdit ? route('admin.hero-slides.update', $item) : route('admin.hero-slides.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.hero-slides.index" :hasFile="true">
    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Judul</span>
        <input type="text" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}">
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Subtitle / Deskripsi</span>
        <textarea name="subtitle" rows="3" class="{{ $inputClass }}">{{ old('subtitle', $item?->subtitle) }}</textarea>
    </label>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Teks Tombol</span>
            <input type="text" name="button_text" value="{{ old('button_text', $item?->button_text) }}" class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">URL Tombol</span>
            <input type="text" name="button_url" value="{{ old('button_url', $item?->button_url) }}" placeholder="/perangkat-ajar" class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Urutan</span>
            <input type="number" name="order" min="0" value="{{ old('order', $item?->order ?? 0) }}" required class="{{ $inputClass }}">
        </label>
    </div>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Gambar Latar (JPG/PNG/WebP, maks. 2 MB)</span>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
        @if ($item?->image_path)
            <img src="{{ AppSupportMedia::url($item->image_path) }}" alt="Gambar saat ini" class="mt-xs w-32 h-20 object-cover rounded border border-outline-variant">
        @endif
    </label>
</x-admin-form>
