@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'light' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-xs']) }}>
    @if ($eyebrow)
        <span @class([
            'font-label text-label-md uppercase tracking-wider',
            'text-gold-accent' => $light,
            'text-secondary' => ! $light,
        ])>{{ $eyebrow }}</span>
    @endif
    <h2 @class([
        'font-headline text-headline-lg',
        'text-on-primary' => $light,
        'text-primary' => ! $light,
    ])>{{ $title }}</h2>
    @if ($description)
        <p @class([
            'font-body text-body-md',
            'text-primary-container' => $light,
            'text-on-surface-variant' => ! $light,
        ])>{{ $description }}</p>
    @endif
</div>
