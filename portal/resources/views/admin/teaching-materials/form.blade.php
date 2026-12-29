@php
    $item = $item ?? null;
    $isEdit = $item !== null;
    $inputClass = 'w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none';
    $labelClass = 'flex flex-col gap-xs';
    $labelTextClass = 'font-label text-label-md text-on-surface';
@endphp
<x-admin-form :title="$isEdit ? 'Edit Perangkat Ajar' : 'Tambah Perangkat Ajar'" :action="$isEdit ? route('admin.teaching-materials.update', $item) : route('admin.teaching-materials.store')" :method="$isEdit ? 'PUT' : 'POST'" cancelRoute="admin.teaching-materials.index" :hasFile="true">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Judul</span>
            <input type="text" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Slug (opsional, otomatis dari judul)</span>
            <input type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Program Studi</span>
            <select name="study_program_id" required class="{{ $inputClass }}">
                <option value="">Pilih Program Studi</option>
                @foreach ($programs as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) old('study_program_id', $item?->study_program_id) === (string) $prodi->id)>{{ $prodi->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Jenjang</span>
            <select name="level" class="{{ $inputClass }}">
                <option value="">Pilih Jenjang</option>
                @foreach ($levels as $lvl)
                    <option value="{{ $lvl }}" @selected(old('level', $item?->level) === $lvl)>{{ $lvl }}</option>
                @endforeach
            </select>
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Mata Pelajaran</span>
            <input type="text" name="subject" value="{{ old('subject', $item?->subject) }}" class="{{ $inputClass }}">
        </label>
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Tipe Berkas</span>
            <select name="file_type" class="{{ $inputClass }}">
                <option value="">Otomatis dari berkas</option>
                @foreach ($fileTypes as $type)
                    <option value="{{ $type }}" @selected(old('file_type', $item?->file_type) === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Deskripsi</span>
        <textarea name="description" rows="4" class="{{ $inputClass }}">{{ old('description', $item?->description) }}</textarea>
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Berkas PDF/DOCX/PPTX {{ $isEdit ? '(kosongkan bila tidak diganti)' : '(wajib)' }} · maks. 10 MB</span>
        <input type="file" name="file" accept=".pdf,.docx,.pptx" {{ $isEdit ? '' : 'required' }} class="{{ $inputClass }}">
        @if ($item?->file_path)
            <span class="font-body text-body-sm text-outline">Berkas saat ini: {{ $item->file_path }} ({{ $item->file_size }})</span>
        @endif
    </label>

    <label class="inline-flex items-center gap-sm font-body text-body-md text-on-surface">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item?->is_published)) class="rounded border-outline-variant text-primary">
        Publikasikan di repositori
    </label>
</x-admin-form>
