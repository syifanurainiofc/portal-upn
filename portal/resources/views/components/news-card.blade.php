@props([
    'post',
    'featured' => false,
])

@php
    $detailRoute = $post['type'] === 'pengumuman' ? 'pengumuman.show' : 'berita.show';
    $imageClass = $featured ? 'w-full h-64 md:h-80 object-cover' : 'w-full h-48 object-cover';
@endphp

<article {{ $attributes->merge(['class' => 'bg-surface-container-lowest rounded-md border border-outline-variant overflow-hidden shadow-sm flex flex-col h-full']) }}>
    <img src="{{ asset($post['image_path']) }}" alt="{{ $post['title'] }}" class="{{ $imageClass }}" loading="lazy">
    <div class="p-lg flex flex-col justify-between gap-md flex-1">
        <div class="flex flex-col gap-xs">
            <div class="flex items-center justify-between gap-sm">
                <span class="font-label text-label-sm text-secondary uppercase tracking-wider">{{ $post['category'] }}</span>
                <span class="font-body text-body-sm text-outline tabular-nums">{{ $post['date'] }}</span>
            </div>
            <h3 class="font-title text-title-lg text-on-surface">
                <a href="{{ route($detailRoute, $post['slug']) }}" class="hover:text-primary transition-colors duration-150">{{ $post['title'] }}</a>
            </h3>
            <p class="font-body text-body-md text-on-surface-variant">{{ $post['excerpt'] }}</p>
        </div>
        <a href="{{ route($detailRoute, $post['slug']) }}" class="font-label text-label-md text-primary underline underline-offset-4 hover:text-secondary transition-colors duration-150 self-start">
            Baca Selengkapnya
        </a>
    </div>
</article>
