@props([
    'variant' => 'mute', // ok | warn | bad | info | mute | gold | outline
    'dot' => true,
])

@php
    $warna = [
        'ok' => 'bg-ok-soft text-ok',
        'warn' => 'bg-warn-soft text-warn',
        'bad' => 'bg-bad-soft text-bad',
        'info' => 'bg-info-soft text-info',
        'mute' => 'bg-mute-soft text-mute',
        'gold' => 'bg-accent-soft text-accent-ink',
        'outline' => 'bg-transparent text-ink-muted ring-1 ring-inset ring-line-strong',
    ][$variant] ?? 'bg-mute-soft text-mute';
@endphp

<span {{ $attributes->class("inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-[0.8rem] font-semibold leading-normal {$warna}") }}>
    @if ($dot)
        <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
