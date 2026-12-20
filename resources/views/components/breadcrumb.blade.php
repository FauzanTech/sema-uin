@props(['items' => []])

@php
    $semua = array_merge([['label' => 'Beranda', 'url' => url('/')]], $items);
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($semua)->values()->map(fn ($item, $i) => array_filter([
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $item['label'],
            'item' => isset($item['url']) ? url($item['url']) : url()->current(),
        ]))->all(),
    ];
@endphp

<nav aria-label="Breadcrumb" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-1.5 text-sm text-ink-muted">
        @foreach ($semua as $item)
            <li class="flex items-center gap-1.5">
                @if (! $loop->first)
                    <x-ikon name="chevron-kanan" class="size-3.5 opacity-60" />
                @endif
                @if (isset($item['url']) && ! $loop->last)
                    <a href="{{ $item['url'] }}" wire:navigate class="rounded-full px-1 text-ink-muted no-underline hover:text-primary hover:underline">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" class="line-clamp-1 max-w-[40ch] px-1 font-medium text-ink">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
