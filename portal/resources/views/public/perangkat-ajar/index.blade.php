<x-public-layout title="Repositori Perangkat Ajar">
    <x-page-header title="Repositori Perangkat Ajar" subtitle="Telusuri dan unduh modul ajar, silabus, RPP, serta instrumen asesmen pembelajaran terkurasi dari program studi kependidikan UPN." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Repositori Perangkat Ajar'],
    ]" />

    <section class="max-w-7xl mx-auto px-md sm:px-xl py-xl flex flex-col gap-lg" x-data="{ view: 'card' }">
        <form action="{{ route('perangkat-ajar.index') }}" method="GET" class="bg-surface-container-lowest rounded-md border border-outline-variant p-lg shadow-sm grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-md items-end">
            <div class="lg:col-span-3">
                <label class="flex flex-col gap-xs">
                    <span class="font-label text-label-md text-on-surface">Pencarian Perangkat Ajar</span>
                    <div class="relative flex items-center">
                        <span aria-hidden="true" class="material-symbols-outlined text-title-md text-outline absolute left-md pointer-events-none">search</span>
                        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari judul atau penyusun..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-2xl pr-md py-sm font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none">
                    </div>
                </label>
            </div>

            <div class="lg:col-span-2">
                <label class="flex flex-col gap-xs">
                    <span class="font-label text-label-md text-on-surface">Jenjang Pendidikan</span>
                    <select name="jenjang" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none">
                        <option value="">Semua Jenjang</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level }}" @selected($filters['jenjang'] === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="lg:col-span-2">
                <label class="flex flex-col gap-xs">
                    <span class="font-label text-label-md text-on-surface">Program Studi</span>
                    <select name="program_studi" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none">
                        <option value="">Semua Program Studi</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program }}" @selected($filters['program_studi'] === $program)>{{ $program }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="lg:col-span-2">
                <label class="flex flex-col gap-xs">
                    <span class="font-label text-label-md text-on-surface">Mata Pelajaran</span>
                    <select name="mata_pelajaran" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject }}" @selected($filters['mata_pelajaran'] === $subject)>{{ $subject }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="lg:col-span-3 flex flex-wrap items-center justify-start lg:justify-end gap-sm">
                <button type="submit" class="inline-flex items-center gap-xs px-md py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_alt</span>
                    Terapkan
                </button>
                <a href="{{ route('perangkat-ajar.index') }}" class="inline-flex items-center gap-xs px-md py-sm rounded border border-outline-variant bg-surface-container-low text-on-surface-variant hover:text-primary hover:border-primary transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
                    <span class="font-label text-label-md">Reset</span>
                </a>
                <div class="h-6 w-px bg-outline-variant hidden lg:block" aria-hidden="true"></div>
                <div class="flex items-center gap-xs">
                    <button type="button" @click="view = 'card'" :class="view === 'card' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:text-primary'" class="w-10 h-10 rounded flex items-center justify-center transition-colors" aria-label="Tampilan kartu">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">grid_view</span>
                    </button>
                    <button type="button" @click="view = 'table'" :class="view === 'table' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:text-primary'" class="w-10 h-10 rounded flex items-center justify-center transition-colors" aria-label="Tampilan tabel">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">table_rows</span>
                    </button>
                </div>
            </div>
        </form>

        <div class="flex items-center justify-between gap-md">
            <p class="font-body text-body-md text-on-surface-variant">
                Menampilkan <strong class="text-primary tabular-nums">{{ $materials->count() }}</strong> perangkat ajar terverifikasi
            </p>
        </div>

        @if ($materials->count() > 0)
            <div x-show="view === 'card'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($materials as $material)
                    <x-material-card :material="$material" />
                @endforeach
            </div>

            <div x-show="view === 'table'" x-cloak class="w-full overflow-x-auto bg-surface-container-lowest rounded-md border border-outline-variant shadow-sm">
                <table class="w-full text-left border-collapse min-w-[760px]">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">Judul Perangkat Ajar</th>
                            <th scope="col" class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">Program Studi</th>
                            <th scope="col" class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">Jenjang</th>
                            <th scope="col" class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">Mata Pelajaran</th>
                            <th scope="col" class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($materials as $material)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-lg py-md">
                                    <a href="{{ route('perangkat-ajar.show', $material['slug']) }}" class="font-title text-title-md text-on-surface hover:text-primary">{{ $material['title'] }}</a>
                                    <p class="font-mono text-mono-sm text-outline mt-xs">{{ $material['file_type'] }} · {{ $material['file_size'] }}</p>
                                </td>
                                <td class="px-lg py-md font-body text-body-md text-on-surface-variant">{{ $material['program_studi'] }}</td>
                                <td class="px-lg py-md"><span class="px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm whitespace-nowrap">{{ $material['level'] }}</span></td>
                                <td class="px-lg py-md font-body text-body-md text-on-surface-variant">{{ $material['subject'] }}</td>
                                <td class="px-lg py-md">
                                    <a href="{{ route('perangkat-ajar.download', $material['slug']) }}" class="inline-flex items-center gap-xs px-md py-xs rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md transition-colors">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                                        Unduh
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-xl text-center">
                <p class="font-title text-title-lg text-primary">Perangkat ajar tidak ditemukan.</p>
                <p class="font-body text-body-md text-on-surface-variant mt-xs">Coba ubah kata kunci atau filter pencarian.</p>
            </div>
        @endif

        <x-pagination :paginator="$materials" />
    </section>
</x-public-layout>
