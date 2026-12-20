{{-- Angka statistik dengan animasi counter (Tahap 1, animasi 2). --}}
@props([
    'nilai' => 0,
    'label',
])

<div {{ $attributes }}>
    <p class="font-display text-[clamp(2.6rem,5vw,3.75rem)] font-semibold leading-none tracking-tight tabular-nums">
        <span x-data="counter({{ (int) $nilai }})" x-intersect.once="start()" x-text="display">{{ number_format($nilai, 0, ',', '.') }}</span>
    </p>
    <p class="mt-3 text-[0.95rem] leading-snug text-ink-muted">{{ $label }}</p>
</div>
