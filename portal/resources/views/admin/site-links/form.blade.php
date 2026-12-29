@php
    $item = $item ?? $link ?? null;
    $isEdit = $item !== null;
    $inputClass = 'h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'text-sm font-medium text-slate-700';
@endphp
<x-admin-form
    :title="$isEdit ? 'Edit Tautan' : 'Tambah Tautan'"
    :description="$isEdit ? 'Perbarui tautan sistem/layanan yang sudah ada.' : 'Tambahkan tautan sistem atau layanan baru.'"
    :action="$isEdit ? route('admin.site-links.update', $item) : route('admin.site-links.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    cancelRoute="admin.site-links.index"
    :submitLabel="$isEdit ? 'Perbarui' : 'Simpan'"
>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $labelClass }}">
            <label for="label" class="{{ $labelTextClass }}">Label <span class="text-error">*</span></label>
            <input id="label" type="text" name="label" value="{{ old('label', $item?->label) }}" required class="{{ $inputClass }}" placeholder="Contoh: SIAKAD">
            @error('label')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="url" class="{{ $labelTextClass }}">URL <span class="text-error">*</span></label>
            <input id="url" type="url" name="url" value="{{ old('url', $item?->url) }}" required placeholder="https://..." class="{{ $inputClass }}">
            @error('url')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="category" class="{{ $labelTextClass }}">Kategori <span class="text-error">*</span></label>
            <select id="category" name="category" required class="{{ $inputClass }}">
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $item?->category) === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            @error('category')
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
    </div>
</x-admin-form>

