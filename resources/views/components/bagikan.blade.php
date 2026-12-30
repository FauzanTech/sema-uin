@props(['judul'])

<div x-data="{ tersalin: false }" {{ $attributes->class('flex flex-wrap items-center gap-3 border-t border-line pt-6') }}>
    <span class="text-sm font-semibold">Bagikan:</span>
    <a href="https://wa.me/?text={{ urlencode($judul.' '.url()->current()) }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-line-strong px-4 text-sm font-semibold text-ink no-underline hover:bg-surface-2"><x-ikon name="whatsapp" class="size-4" /> WhatsApp</a>
    <a href="https://x.com/intent/post?text={{ urlencode($judul) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-line-strong px-4 text-sm font-semibold text-ink no-underline hover:bg-surface-2"><x-ikon name="x" class="size-4" /> X</a>
    <button type="button" x-on:click="navigator.clipboard.writeText(location.href); tersalin = true; setTimeout(() => tersalin = false, 2000)" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-line-strong px-4 text-sm font-semibold hover:bg-surface-2"><x-ikon name="tautan" class="size-4" /> <span x-text="tersalin ? 'Tautan tersalin' : 'Salin tautan'">Salin tautan</span></button>
</div>
