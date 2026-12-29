@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Tautan' : 'Tambah Tautan'" :action="$isEdit ? route('admin.site-links.update', $item) : route('admin.site-links.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.site-links.index">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Label</span>
            <input type="text" name="label" value="{{ old('label', $item?->label) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">URL</span>
            <input type="url" name="url" value="{{ old('url', $item?->url) }}" required placeholder="https://..." class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Kategori</span>
            <select name="category" required class="{{ $inputClass }}">
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $item?->category) === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Urutan</span>
            <input type="number" name="order" min="0" value="{{ old('order', $item?->order ?? 0) }}" required class="{{ $inputClass }}">
        </label>
    </div>
</x-admin-form>
