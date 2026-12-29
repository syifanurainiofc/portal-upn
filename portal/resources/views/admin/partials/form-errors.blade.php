@if ($errors->any())
    <div class="rounded border border-error/40 bg-error-container px-md py-sm font-body text-body-md text-on-error-container flex flex-col gap-xs">
        @foreach ($errors->all() as $error)
            <span>{{ $error }}</span>
        @endforeach
    </div>
@endif
