@if ($errors->any())
    <div class="mb-6 flex flex-col gap-1 rounded-lg border border-error/40 bg-error-container px-4 py-3 text-sm text-on-error-container">
        @foreach ($errors->all() as $error)
            <p class="mt-0 text-xs leading-5">{{ $error }}</p>
        @endforeach
    </div>
@endif
