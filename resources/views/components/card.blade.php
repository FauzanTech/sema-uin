@props([
    'hover' => false,
    'href' => null,
    'as' => 'article',
])

@php
    $classes = 'block rounded-card border border-line bg-surface p-6 text-ink no-underline';

    if ($hover || $href) {
        $classes .= ' transition-[transform,box-shadow,border-color] duration-300 ease-(--ease-out) hover:-translate-y-[3px] hover:border-line-strong hover:shadow-card motion-reduce:hover:translate-y-0';
    }
@endphp

@if ($href)
    <a href="{{ $href }}" wire:navigate {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <{{ $as }} {{ $attributes->class($classes) }}>{{ $slot }}</{{ $as }}>
@endif
