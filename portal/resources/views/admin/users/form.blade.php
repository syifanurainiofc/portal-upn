@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Pengguna' : 'Tambah Pengguna'" :action="$isEdit ? route('admin.users.update', $item) : route('admin.users.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.users.index">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Nama</span>
            <input type="text" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Email</span>
            <input type="email" name="email" value="{{ old('email', $item?->email) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Role</span>
            <select name="role" required class="{{ $inputClass }}">
                <option value="admin" @selected(old('role', $item?->role) === 'admin')>Admin</option>
                <option value="editor" @selected(old('role', $item?->role) === 'editor')>Editor</option>
            </select>
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Password {{ $isEdit ? '(kosongkan bila tidak diubah)' : '' }}</span>
            <input type="password" name="password" {{ $isEdit ? '' : 'required' }} autocomplete="new-password" class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Konfirmasi Password</span>
            <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} autocomplete="new-password" class="{{ $inputClass }}">
        </label>
    </div>
</x-admin-form>
