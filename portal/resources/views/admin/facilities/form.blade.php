@php
    $item = $item ?? $facility ?? null;
    $isEdit = $item !== null;
    $inputClass = 'h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $textareaClass = 'w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $fileClass = 'block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface file:mr-3 file:rounded-md file:border-0 file:bg-surface-container-low file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-surface-container';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'text-sm font-medium text-slate-700';
@endphp
<x-admin-form
    :title="$isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas'"
    :description="$isEdit ? 'Perbarui informasi fasilitas kampus yang sudah ada.' : 'Isi data fasilitas baru untuk ditampilkan di portal.'"
    :action="$isEdit ? route('admin.facilities.update', $item) : route('admin.facilities.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    cancelRoute="admin.facilities.index"
    :hasFile="true"
    :submitLabel="$isEdit ? 'Perbarui' : 'Simpan'"
>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $labelClass }}">
            <label for="name" class="{{ $labelTextClass }}">Nama Fasilitas <span class="text-error">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}" placeholder="Contoh: Laboratorium Komputer">
            @error('name')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="slug" class="{{ $labelTextClass }}">Slug <span class="font-normal text-on-surface-variant">(opsional)</span></label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}" placeholder="contoh: laboratorium-komputer">
            @error('slug')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="description" class="{{ $labelTextClass }}">Deskripsi</label>
            <textarea id="description" name="description" rows="5" class="{{ $textareaClass }}" placeholder="Jelaskan fasilitas ini secara singkat">{{ old('description', $item?->description) }}</textarea>
            @error('description')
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

