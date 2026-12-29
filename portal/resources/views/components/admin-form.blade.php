@props([
    'title',
    'description' => null,
    'action',
    'method' => 'POST',
    'cancelRoute',
    'hasFile' => false,
    'submitLabel' => 'Simpan',
])

<x-admin-layout :title="$title">
    <div class="mx-auto w-full max-w-5xl">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-primary">{{ $title }}</h1>
                @if ($description)
                    <p class="font-body text-body-md text-on-surface-variant">{{ $description }}</p>
                @endif
            </div>
            <a href="{{ route($cancelRoute) }}" class="inline-flex h-10 items-center gap-2 self-start rounded-lg border border-outline-variant bg-white px-4 text-sm font-medium text-slate-700 hover:bg-surface-container-low hover:text-primary">
                <span aria-hidden="true">&larr;</span>
                Kembali
            </a>
        </div>

        @include('admin.partials.form-errors')

        <form method="POST" action="{{ $action }}" @if ($hasFile) enctype="multipart/form-data" @endif class="rounded-xl border border-outline-variant bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div class="flex flex-col gap-6">
                {{ $slot }}

                <div class="flex items-center justify-end gap-3 border-t border-outline-variant pt-6">
                    <a href="{{ route($cancelRoute) }}" class="inline-flex h-10 items-center justify-center rounded-lg border border-outline-variant bg-white px-5 text-sm font-semibold text-slate-700 hover:bg-surface-container-low">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex h-10 items-center justify-center rounded-lg bg-primary px-5 text-sm font-semibold text-on-primary hover:bg-primary-hover">
                        {{ $submitLabel }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>
