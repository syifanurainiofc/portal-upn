@props([
    'title',
    'description' => null,
    'action',
    'method' => 'POST',
    'cancelRoute',
    'hasFile' => false,
])

<x-admin-layout :title="$title">
    <div class="flex flex-col gap-xs">
        <h1 class="font-headline text-headline-lg text-primary">{{ $title }}</h1>
        @if ($description)
            <p class="font-body text-body-md text-on-surface-variant">{{ $description }}</p>
        @endif
    </div>

    @include('admin.partials.form-errors')

    <form method="POST" action="{{ $action }}" @if ($hasFile) enctype="multipart/form-data" @endif class="bg-surface-container-lowest border border-outline-variant rounded-md p-lg flex flex-col gap-lg">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        {{ $slot }}

        <div class="flex flex-wrap items-center gap-sm pt-md border-t border-outline-variant">
            <button type="submit" class="inline-flex items-center gap-xs px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                Simpan
            </button>
            <a href="{{ route($cancelRoute) }}" class="inline-flex items-center gap-xs px-lg py-sm rounded border border-outline-variant font-label text-label-lg text-on-surface-variant hover:text-primary">Batal</a>
        </div>
    </form>
</x-admin-layout>
