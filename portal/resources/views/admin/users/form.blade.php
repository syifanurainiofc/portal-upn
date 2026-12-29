@php
    $item = $item ?? $user ?? null;
    $isEdit = $item !== null;
    $inputClass = 'h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'text-sm font-medium text-slate-700';
@endphp
<x-admin-form
    :title="$isEdit ? 'Edit Pengguna' : 'Tambah Pengguna'"
    :description="$isEdit ? 'Perbarui data pengguna. Kosongkan password bila tidak ingin mengubahnya.' : 'Buat akun pengguna baru untuk mengelola portal.'"
    :action="$isEdit ? route('admin.users.update', $item) : route('admin.users.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    cancelRoute="admin.users.index"
    :submitLabel="$isEdit ? 'Perbarui' : 'Simpan'"
>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $labelClass }}">
            <label for="name" class="{{ $labelTextClass }}">Nama <span class="text-error">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name', $item?->name) }}" required class="{{ $inputClass }}" placeholder="Nama lengkap pengguna">
            @error('name')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="email" class="{{ $labelTextClass }}">Email <span class="text-error">*</span></label>
            <input id="email" type="email" name="email" value="{{ old('email', $item?->email) }}" required class="{{ $inputClass }}" placeholder="nama@upn.ac.id">
            @error('email')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="role" class="{{ $labelTextClass }}">Role <span class="text-error">*</span></label>
            <select id="role" name="role" required class="{{ $inputClass }}">
                <option value="admin" @selected(old('role', $item?->role) === 'admin')>Admin</option>
                <option value="editor" @selected(old('role', $item?->role) === 'editor')>Editor</option>
            </select>
            @error('role')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="password" class="{{ $labelTextClass }}">Password @if (! $isEdit)<span class="text-error">*</span>@else<span class="font-normal text-on-surface-variant">(kosongkan bila tidak diubah)</span>@endif</label>
            <input id="password" type="password" name="password" @unless($isEdit) required @endunless autocomplete="new-password" class="{{ $inputClass }}" placeholder="{{ $isEdit ? 'Biarkan kosong untuk mempertahankan password lama' : 'Minimal 8 karakter' }}">
            @error('password')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="password_confirmation" class="{{ $labelTextClass }}">Konfirmasi Password @unless($isEdit)<span class="text-error">*</span>@endunless</label>
            <input id="password_confirmation" type="password" name="password_confirmation" @unless($isEdit) required @endunless autocomplete="new-password" class="{{ $inputClass }}" placeholder="Ulangi password">
        </div>
    </div>
</x-admin-form>

