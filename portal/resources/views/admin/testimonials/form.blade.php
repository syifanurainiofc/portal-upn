@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Testimoni' : 'Tambah Testimoni'" :action="$isEdit ? route('admin.testimonials.update', $item) : route('admin.testimonials.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.testimonials.index" :hasFile="true">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Nama</span>
            <input type="text" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Peran / Jabatan</span>
            <input type="text" name="role" value="{{ old('role', $item?->role) }}" class="{{ $inputClass }}">
        </label>
    </div>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Kutipan</span>
        <textarea name="content" rows="4" required class="{{ $inputClass }}">{{ old('content', $item?->content) }}</textarea>
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Avatar (opsional)</span>
        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
        @if ($item?->avatar_path)
            <img src="{{ AppSupportMedia::url($item->avatar_path) }}" alt="Avatar saat ini" class="mt-xs w-16 h-16 object-cover rounded-full border border-outline-variant">
        @endif
    </label>
</x-admin-form>
