@php
    $item = $item ?? $testimonial ?? null;
    $isEdit = $item !== null;
    $inputClass = 'h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $textareaClass = 'w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $fileClass = 'block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface file:mr-3 file:rounded-md file:border-0 file:bg-surface-container-low file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-surface-container';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'text-sm font-medium text-slate-700';
@endphp
<x-admin-form
    :title="$isEdit ? 'Edit Testimoni' : 'Tambah Testimoni'"
    :description="$isEdit ? 'Perbarui testimoni yang sudah ada.' : 'Tambahkan testimoni baru untuk ditampilkan di portal.'"
    :action="$isEdit ? route('admin.testimonials.update', $item) : route('admin.testimonials.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    cancelRoute="admin.testimonials.index"
    :hasFile="true"
    :submitLabel="$isEdit ? 'Perbarui' : 'Simpan'"
>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $labelClass }}">
            <label for="name" class="{{ $labelTextClass }}">Nama <span class="text-error">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}" placeholder="Nama pemberi testimoni">
            @error('name')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="role" class="{{ $labelTextClass }}">Peran / Jabatan</label>
            <input id="role" type="text" name="role" value="{{ old('role', $item?->role) }}" class="{{ $inputClass }}" placeholder="Contoh: Alumni PGSD 2022">
            @error('role')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="content" class="{{ $labelTextClass }}">Kutipan <span class="text-error">*</span></label>
            <textarea id="content" name="content" rows="5" required class="{{ $textareaClass }}" placeholder="Tulis isi testimoni">{{ old('content', $item?->content) }}</textarea>
            @error('content')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="avatar" class="{{ $labelTextClass }}">Avatar <span class="font-normal text-on-surface-variant">(opsional, JPG/PNG/WebP, maks. 2 MB)</span></label>
            @if ($item?->avatar_path)
                <div class="mb-2 flex items-center gap-3">
                    <img src="{{ App\Support\Media::url($item->avatar_path) }}" alt="Avatar saat ini" class="h-16 w-16 rounded-full border border-outline-variant object-cover">
                    <p class="text-xs text-on-surface-variant">Avatar saat ini. Unggah file baru jika ingin mengganti.</p>
                </div>
            @endif
            <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="{{ $fileClass }}">
            @error('avatar')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>
    </div>
</x-admin-form>

