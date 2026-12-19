@props([
    'variant' => 'primary', // primary | accent | secondary | ghost
    'size' => 'md',         // sm | md
    'href' => null,
    'navigate' => true,     // wire:navigate untuk tautan internal
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-full border font-semibold leading-none whitespace-nowrap '
        .'transition-[background-color,color,border-color,transform,box-shadow] duration-200 ease-(--ease-out) '
        .'hover:-translate-y-px hover:shadow-card active:translate-y-0 active:shadow-none '
        .'motion-reduce:hover:translate-y-0 '
        .'disabled:pointer-events-none disabled:opacity-50 [&_svg]:size-[18px] [&_svg]:shrink-0';

    $variants = [
        'primary' => 'bg-primary text-on-primary border-primary hover:bg-primary-hover hover:border-primary-hover',
        'accent' => 'bg-accent text-on-accent border-accent',
        'secondary' => 'bg-surface text-ink border-line-strong',
        'ghost' => 'bg-transparent text-primary border-transparent hover:bg-primary-soft hover:shadow-none',
    ];

    $sizes = [
        'sm' => 'min-h-9 px-3.5 text-sm',
        'md' => 'min-h-11 px-5 text-[0.95rem]',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $navigate ? 'wire:navigate' : '' }} {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>{{ $slot }}</button>
@endif
