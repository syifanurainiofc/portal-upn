@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Program Studi' : 'Tambah Program Studi'" :action="$isEdit ? route('admin.study-programs.update', $item) : route('admin.study-programs.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.study-programs.index" :hasFile="true">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Nama Program Studi</span>
            <input type="text" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Slug (opsional)</span>
            <input type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Jenjang</span>
            <select name="degree" class="{{ $inputClass }}">
                <option value="">Pilih Jenjang</option>
                @foreach ($degrees as $degree)
                    <option value="{{ $degree }}" @selected(old('degree', $item?->degree) === $degree)>{{ $degree }}</option>
                @endforeach
            </select>
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Fakultas</span>
            <input type="text" name="faculty" value="{{ old('faculty', $item?->faculty) }}" class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Akreditasi</span>
            <input type="text" name="accreditation" value="{{ old('accreditation', $item?->accreditation) }}" class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Ikon Material Symbols</span>
            <input type="text" name="icon" value="{{ old('icon', $item?->icon) }}" placeholder="menu_book" class="{{ $inputClass }}">
        </label>
    </div>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Deskripsi Singkat</span>
        <textarea name="description" rows="3" class="{{ $inputClass }}">{{ old('description', $item?->description) }}</textarea>
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Profil Lengkap</span>
        <textarea name="profile" rows="5" class="{{ $inputClass }}">{{ old('profile', $item?->profile) }}</textarea>
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Gambar (opsional)</span>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
    </label>
</x-admin-form>
