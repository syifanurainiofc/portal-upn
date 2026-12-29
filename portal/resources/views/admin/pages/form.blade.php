@php
    $item = $item ?? $page ?? null;
    $isEdit = $item !== null;
    $inputClass = 'h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $textareaClass = 'w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $fileClass = 'block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface file:mr-3 file:rounded-md file:border-0 file:bg-surface-container-low file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-surface-container';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'text-sm font-medium text-slate-700';
@endphp
<x-admin-form
    :title="$isEdit ? 'Edit Halaman Statis' : 'Tambah Halaman Statis'"
    :description="$isEdit ? 'Perbarui konten halaman statis yang sudah ada.' : 'Buat halaman statis baru untuk konten tetap di portal.'"
    :action="$isEdit ? route('admin.pages.update', $item) : route('admin.pages.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    cancelRoute="admin.pages.index"
    :hasFile="true"
    :submitLabel="$isEdit ? 'Perbarui' : 'Simpan'"
>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $labelClass }}">
            <label for="key" class="{{ $labelTextClass }}">Key Halaman <span class="text-error">*</span></label>
            <input id="key" type="text" name="key" value="{{ old('key', $item?->key) }}" required class="{{ $inputClass }}" placeholder="contoh: sambutan-pimpinan">
            <p class="mt-1 text-xs text-on-surface-variant">Kunci unik untuk pemanggilan di kode (mis. <span class="font-mono">sambutan-pimpinan</span>, <span class="font-mono">visi-misi</span>).</p>
            @error('key')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="title" class="{{ $labelTextClass }}">Judul <span class="text-error">*</span></label>
            <input id="title" type="text" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}" placeholder="Judul halaman">
            @error('title')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="slug" class="{{ $labelTextClass }}">Slug <span class="font-normal text-on-surface-variant">(opsional)</span></label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}" placeholder="contoh: sambutan-pimpinan">
            @error('slug')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="content" class="{{ $labelTextClass }}">Konten <span class="text-error">*</span></label>
            <textarea id="content" name="content" rows="12" required class="{{ $textareaClass }}" placeholder="Tulis isi halaman di sini">{{ old('content', $item?->content) }}</textarea>
            @error('content')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="image" class="{{ $labelTextClass }}">Gambar <span class="font-normal text-on-surface-variant">(opsional, JPG/PNG/WebP, maks. 2 MB)</span></label>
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

