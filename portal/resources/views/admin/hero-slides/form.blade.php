@php
    $item = $item ?? $slide ?? null;
    $isEdit = $item !== null;
    $inputClass = 'h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $textareaClass = 'w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $fileClass = 'block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface file:mr-3 file:rounded-md file:border-0 file:bg-surface-container-low file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-surface-container';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'text-sm font-medium text-slate-700';
@endphp
<x-admin-form
    :title="$isEdit ? 'Edit Hero Slide' : 'Tambah Hero Slide'"
    :description="$isEdit ? 'Perbarui slide hero yang tampil di beranda.' : 'Tambah slide baru untuk hero beranda portal.'"
    :action="$isEdit ? route('admin.hero-slides.update', $item) : route('admin.hero-slides.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    cancelRoute="admin.hero-slides.index"
    :hasFile="true"
    :submitLabel="$isEdit ? 'Perbarui' : 'Simpan'"
>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $labelClass }} md:col-span-2">
            <label for="title" class="{{ $labelTextClass }}">Judul <span class="text-error">*</span></label>
            <input id="title" type="text" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}" placeholder="Judul utama slide">
            @error('title')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="subtitle" class="{{ $labelTextClass }}">Subtitle / Deskripsi</label>
            <textarea id="subtitle" name="subtitle" rows="3" class="{{ $textareaClass }}" placeholder="Teks pendukung singkat di bawah judul">{{ old('subtitle', $item?->subtitle) }}</textarea>
            @error('subtitle')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="button_text" class="{{ $labelTextClass }}">Teks Tombol</label>
            <input id="button_text" type="text" name="button_text" value="{{ old('button_text', $item?->button_text) }}" class="{{ $inputClass }}" placeholder="Contoh: Jelajahi Perangkat Ajar">
            @error('button_text')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="button_url" class="{{ $labelTextClass }}">URL Tombol</label>
            <input id="button_url" type="text" name="button_url" value="{{ old('button_url', $item?->button_url) }}" placeholder="/perangkat-ajar" class="{{ $inputClass }}">
            @error('button_url')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="order" class="{{ $labelTextClass }}">Urutan <span class="text-error">*</span></label>
            <input id="order" type="number" name="order" min="0" value="{{ old('order', $item?->order ?? 0) }}" required class="{{ $inputClass }}">
            <p class="mt-1 text-xs text-on-surface-variant">Angka lebih kecil tampil lebih dulu.</p>
            @error('order')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="image" class="{{ $labelTextClass }}">Gambar Latar <span class="font-normal text-on-surface-variant">(JPG/PNG/WebP, maks. 2 MB)</span></label>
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
    </div>
</x-admin-form>

