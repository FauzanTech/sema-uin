{{-- Tombol pil untuk filter/tab. Gunakan dengan wire:click; set :aktif. --}}
@props(['aktif' => false])

<button type="button" aria-pressed="{{ $aktif ? 'true' : 'false' }}"
        {{ $attributes->class([
            'inline-flex min-h-10 items-center gap-2 whitespace-nowrap rounded-full border px-4 text-sm font-semibold transition-colors duration-200',
            'border-primary bg-primary text-on-primary' => $aktif,
            'border-line-strong bg-surface text-ink-muted hover:border-ink hover:text-ink' => ! $aktif,
        ]) }}>{{ $slot }}</button>
