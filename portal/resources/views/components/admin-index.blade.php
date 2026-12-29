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
    <div class="flex flex-col gap-sm sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-col gap-xs">
            <h1 class="font-headline text-headline-lg text-primary">{{ $title }}</h1>
            @if ($description)
                <p class="font-body text-body-md text-on-surface-variant">{{ $description }}</p>
            @endif
        </div>
        @if ($createRoute)
            <a href="{{ route($createRoute) }}" class="inline-flex items-center justify-center gap-xs px-md py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md shrink-0">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                {{ $createLabel }}
            </a>
        @endif
    </div>

    <form action="{{ route($searchRoute) }}" method="GET" class="bg-surface-container-lowest border border-outline-variant rounded-md p-md flex flex-col md:flex-row gap-sm items-end">
        <label class="flex-1 flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface-variant">Pencarian</span>
            <input type="search" name="q" value="{{ $query }}" placeholder="Cari data..." class="w-full rounded border border-outline-variant bg-surface-container-lowest px-md py-sm font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none">
        </label>
        @isset($filters)
            {{ $filters }}
        @endisset
        <button type="submit" class="inline-flex items-center justify-center gap-xs px-md py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
            Cari
        </button>
        <a href="{{ route($searchRoute) }}" class="inline-flex items-center justify-center px-md py-sm rounded border border-outline-variant font-label text-label-md text-on-surface-variant hover:text-primary">Reset</a>
    </form>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[640px]">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    @foreach ($headers as $header)
                        <th scope="col" class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider">{{ $header }}</th>
                    @endforeach
                    <th scope="col" class="px-lg py-md font-label text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                {{ $slot }}
            </tbody>
        </table>
        @if ($items->isEmpty())
            <p class="px-lg py-lg font-body text-body-md text-on-surface-variant text-center">{{ $emptyMessage }}</p>
        @endif
    </div>

    <x-pagination :paginator="$items" />
</x-admin-layout>
