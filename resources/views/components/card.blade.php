@props([
    'hover' => false,
    'href' => null,
    'as' => 'article',
])

@php
    $classes = 'block rounded-card border border-line bg-surface p-6 text-ink no-underline';

    if ($hover || $href) {
        $classes .= ' group kartu-hidup motion-reduce:hover:translate-y-0';
    }
@endphp

@if ($href)
    <a href="{{ $href }}" wire:navigate x-data x-on:mousemove="const r = $el.getBoundingClientRect(); $el.style.setProperty('--mx', ($event.clientX - r.left) + 'px'); $el.style.setProperty('--my', ($event.clientY - r.top) + 'px')" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <{{ $as }} {{ $attributes->class($classes) }}>{{ $slot }}</{{ $as }}>
@endif
