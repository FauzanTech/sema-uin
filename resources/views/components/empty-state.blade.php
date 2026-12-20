@props(['judul' => 'Belum ada data'])

<div {{ $attributes->class('rounded-card border border-dashed border-line-strong p-8 text-center') }}>
    <p class="font-semibold">{{ $judul }}</p>
    @if (trim($slot))
        <p class="mt-1 text-[0.95rem] text-ink-muted">{{ $slot }}</p>
    @endif
</div>
