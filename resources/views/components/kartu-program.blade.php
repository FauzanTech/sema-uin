{{-- Dua pintu utama: aspirasi dan opini. Dipakai di beranda & halaman Program. --}}
@props(['judul', 'gambar', 'utama', 'kedua', 'gelap' => false])

<article {{ $attributes->class(['relative isolate flex flex-col overflow-hidden rounded-[clamp(1.5rem,3vw,2.25rem)]', 'bg-panel text-white' => $gelap, 'bg-accent text-on-accent' => ! $gelap]) }}>
    <img src="{{ asset('images/'.$gambar) }}" alt="" loading="lazy" decoding="async" class="aspect-[16/9] w-full object-cover">
    <div class="flex flex-1 flex-col p-7 sm:p-9">
        <h3 class="text-[clamp(1.8rem,3.4vw,2.6rem)] text-inherit">{{ $judul }}</h3>
        <p class="mt-3 mb-7 max-w-[46ch] leading-relaxed">{{ $slot }}</p>
        <div class="mt-auto flex flex-wrap gap-3">
            <a href="{{ url($utama[1]) }}" wire:navigate @class(['tombol-cetak inline-flex min-h-12 items-center gap-2 rounded-full px-6 font-semibold no-underline transition-[transform,box-shadow] hover:-translate-y-0.5 motion-reduce:hover:translate-y-0', 'bg-accent text-on-accent [--cetak:color-mix(in_oklab,var(--accent)_60%,#000)]' => $gelap, 'bg-[#1B1F35] text-white [--cetak:#7A5A05]' => ! $gelap])>{{ $utama[0] }} <x-ikon name="panah-kanan" /></a>
            <a href="{{ url($kedua[1]) }}" wire:navigate class="inline-flex min-h-12 items-center rounded-full border border-current px-6 font-semibold text-inherit no-underline transition-transform hover:-translate-y-0.5">{{ $kedua[0] }}</a>
        </div>
    </div>
</article>
