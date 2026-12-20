@props([
    'variant' => 'primary', // primary | accent | secondary | ghost
    'size' => 'md',         // sm | md | lg
    'href' => null,
    'navigate' => true,     // wire:navigate untuk tautan internal
])

@php
    $base = 'kilau inline-flex items-center justify-center gap-2 rounded-full border font-semibold leading-none whitespace-nowrap '
        .'transition-[background-color,color,border-color,transform,box-shadow] duration-300 ease-(--ease-out) '
        .'hover:-translate-y-0.5 active:translate-y-0 active:scale-[.98] '
        .'motion-reduce:hover:translate-y-0 '
        .'disabled:pointer-events-none disabled:opacity-50 [&_svg]:size-[18px] [&_svg]:shrink-0 [&_svg]:transition-transform [&:hover_svg:last-child]:translate-x-0.5';

    $variants = [
        'primary' => 'bg-primary text-on-primary border-primary hover:bg-primary-hover hover:border-primary-hover hover:shadow-[0_10px_30px_-10px_var(--primary)]',
        'accent' => 'bg-accent text-on-accent border-accent hover:shadow-[0_10px_34px_-8px_var(--accent)]',
        'secondary' => 'bg-surface/60 text-ink border-line-strong backdrop-blur hover:border-ink',
        'ghost' => 'bg-transparent text-primary border-transparent hover:bg-primary-soft',
    ];

    $sizes = [
        'sm' => 'min-h-9 px-3.5 text-sm',
        'md' => 'min-h-11 px-5 text-[0.95rem]',
        'lg' => 'min-h-14 px-7 text-base',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $navigate ? 'wire:navigate' : '' }} {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>{{ $slot }}</button>
@endif
