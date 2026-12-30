@props([
    'hover' => false,
    'href' => null,
    'as' => 'article',
])

@php
    $classes = 'block rounded-card border border-line bg-surface p-6 text-ink no-underline';

    if ($hover || $href) {
        $classes .= ' group kartu-cetak relative';
    }
@endphp

@if ($href)
    <a href="{{ $href }}" wire:navigate {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <{{ $as }} {{ $attributes->class($classes) }}>{{ $slot }}</{{ $as }}>
@endif
