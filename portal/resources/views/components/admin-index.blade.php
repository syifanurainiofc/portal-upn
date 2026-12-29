@props([
    'title',
    'description' => null,
    'createRoute' => null,
    'createLabel' => 'Tambah',
    'searchRoute',
    'query' => '',
    'headers' => [],
    'items',
    'emptyMessage' => 'Data tidak ditemukan.',
])

<x-admin-layout :title="$title">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-primary">{{ $title }}</h1>
            @if ($description)
                <p class="font-body text-body-md text-on-surface-variant">{{ $description }}</p>
            @endif
        </div>
        @if ($createRoute)
            <a href="{{ route($createRoute) }}" class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-lg bg-primary px-5 text-sm font-semibold text-on-primary hover:bg-primary-hover">
                <span class="material-symbols-outlined h-5 w-5 text-[20px]" aria-hidden="true">add</span>
                {{ $createLabel }}
            </a>
        @endif
    </div>

    <form action="{{ route($searchRoute) }}" method="GET" class="flex flex-col items-end gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest p-4 md:flex-row">
        <label class="flex w-full min-w-0 flex-1 flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-700">Pencarian</span>
            <input type="search" name="q" value="{{ $query }}" placeholder="Cari data..." class="h-10 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container">
        </label>
        @isset($filters)
            {{ $filters }}
        @endisset
        <button type="submit" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-semibold text-on-primary hover:bg-primary-hover">
            <span class="material-symbols-outlined h-5 w-5 text-[20px]" aria-hidden="true">search</span>
            Cari
        </button>
        <a href="{{ route($searchRoute) }}" class="inline-flex h-10 items-center justify-center rounded-lg border border-outline-variant bg-white px-4 text-sm font-medium text-slate-700 hover:bg-surface-container-low hover:text-primary">Reset</a>
    </form>

    <div class="overflow-x-auto rounded-lg border border-outline-variant bg-surface-container-lowest">
        <table class="w-full min-w-[640px] border-collapse text-left">
            <thead class="border-b border-outline-variant bg-surface-container-low">
                <tr>
                    @foreach ($headers as $header)
                        <th scope="col" @class([
                            'px-5 py-3 align-middle text-left font-label text-label-md uppercase tracking-wider text-on-surface-variant',
                            'whitespace-nowrap' => in_array($header, ['Tanggal', 'Bergabung'], true),
                        ])>{{ $header }}</th>
                    @endforeach
                    <th scope="col" class="whitespace-nowrap px-5 py-3 text-right align-middle font-label text-label-md uppercase tracking-wider text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                {{ $slot }}
            </tbody>
        </table>
        @if ($items->isEmpty())
            <p class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">{{ $emptyMessage }}</p>
        @endif
    </div>

    <x-pagination :paginator="$items" />
</x-admin-layout>
