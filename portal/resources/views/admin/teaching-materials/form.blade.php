@php
    $item = $item ?? $material ?? null;
    $isEdit = $item !== null;
    $inputClass = 'h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $textareaClass = 'w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container';
    $fileClass = 'block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface file:mr-3 file:rounded-md file:border-0 file:bg-surface-container-low file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-surface-container';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'text-sm font-medium text-slate-700';
@endphp
<x-admin-form
    :title="$isEdit ? 'Edit Perangkat Ajar' : 'Tambah Perangkat Ajar'"
    :description="$isEdit ? 'Perbarui informasi perangkat ajar yang sudah ada.' : 'Isi data perangkat ajar baru untuk dipublikasikan di repositori.'"
    :action="$isEdit ? route('admin.teaching-materials.update', $item) : route('admin.teaching-materials.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    cancelRoute="admin.teaching-materials.index"
    :hasFile="true"
    :submitLabel="$isEdit ? 'Perbarui' : 'Simpan'"
>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $labelClass }} md:col-span-2">
            <label for="title" class="{{ $labelTextClass }}">Judul <span class="text-error">*</span></label>
            <input id="title" type="text" name="title" value="{{ old('title', $item?->title) }}" required class="{{ $inputClass }}" placeholder="Masukkan judul perangkat ajar">
            @error('title')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="slug" class="{{ $labelTextClass }}">Slug <span class="font-normal text-on-surface-variant">(opsional, otomatis dari judul)</span></label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="{{ $inputClass }}" placeholder="contoh: rpp-matematika-sd-fase-a">
            @error('slug')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="study_program_id" class="{{ $labelTextClass }}">Program Studi <span class="text-error">*</span></label>
            <select id="study_program_id" name="study_program_id" required class="{{ $inputClass }}">
                <option value="">Pilih Program Studi</option>
                @foreach ($programs as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) old('study_program_id', $item?->study_program_id) === (string) $prodi->id)>{{ $prodi->name }}</option>
                @endforeach
            </select>
            @error('study_program_id')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="level" class="{{ $labelTextClass }}">Jenjang</label>
            <select id="level" name="level" class="{{ $inputClass }}">
                <option value="">Pilih Jenjang</option>
                @foreach ($levels as $lvl)
                    <option value="{{ $lvl }}" @selected(old('level', $item?->level) === $lvl)>{{ $lvl }}</option>
                @endforeach
            </select>
            @error('level')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="subject" class="{{ $labelTextClass }}">Mata Pelajaran</label>
            <input id="subject" type="text" name="subject" value="{{ old('subject', $item?->subject) }}" class="{{ $inputClass }}" placeholder="Contoh: Matematika">
            @error('subject')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }}">
            <label for="file_type" class="{{ $labelTextClass }}">Tipe Berkas</label>
            <select id="file_type" name="file_type" class="{{ $inputClass }}">
                <option value="">Otomatis dari berkas</option>
                @foreach ($fileTypes as $type)
                    <option value="{{ $type }}" @selected(old('file_type', $item?->file_type) === $type)>{{ $type }}</option>
                @endforeach
            </select>
            @error('file_type')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="description" class="{{ $labelTextClass }}">Deskripsi</label>
            <textarea id="description" name="description" rows="5" class="{{ $textareaClass }}" placeholder="Jelaskan isi dan tujuan perangkat ajar ini">{{ old('description', $item?->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="{{ $labelClass }} md:col-span-2">
            <label for="file" class="{{ $labelTextClass }}">Berkas (PDF/DOCX/PPTX, maks. 10 MB) @if (! $isEdit)<span class="text-error">*</span>@else<span class="font-normal text-on-surface-variant">(kosongkan bila tidak diganti)</span>@endif</label>
            @if ($item?->file_path)
                <div class="mb-2 rounded-lg border border-outline-variant bg-surface-container-low px-3 py-2.5 text-sm text-on-surface-variant">
                    <span class="font-medium text-slate-700">Berkas saat ini:</span>
                    {{ basename($item->file_path) }}
                    @if ($item->file_type)
                        <span class="mx-1">&bull;</span>{{ $item->file_type }}
                    @endif
                    @if ($item->file_size)
                        <span class="mx-1">&bull;</span>{{ $item->file_size }}
                    @endif
                </div>
            @endif
            <input id="file" type="file" name="file" accept=".pdf,.docx,.pptx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.openxmlformats-officedocument.presentationml.presentation" @unless($isEdit) required @endunless class="{{ $fileClass }}">
            @error('file')
                <p class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-3">
        <input id="is_published" type="checkbox" name="is_published" value="1" @checked(old('is_published', $item?->is_published ?? true)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary-container">
        <label for="is_published" class="text-sm font-medium text-slate-700">Publikasikan di repositori</label>
    </div>
    @error('is_published')
        <p class="mt-1 text-xs text-error">{{ $message }}</p>
    @enderror
</x-admin-form>

