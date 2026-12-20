@php
    $foto = $galeri->foto->map(fn ($f) => ['src' => $f->url, 'alt' => $f->alt_text, 'caption' => $f->caption])->values();
@endphp

<div x-data="{
        foto: @js($foto),
        i: null,
        buka(n) { this.i = n; this.$nextTick(() => this.$refs.tutup?.focus()) },
        tutup() { const n = this.i; this.i = null; this.$nextTick(() => document.getElementById('foto-' + n)?.focus()) },
        geser(d) { this.i = (this.i + d + this.foto.length) % this.foto.length },
     }"
     x-on:keydown.escape.window="i !== null && tutup()"
     x-on:keydown.arrow-right.window="i !== null && geser(1)"
     x-on:keydown.arrow-left.window="i !== null && geser(-1)">
    <x-page-header bab="Galeri" :judul="$galeri->judul" :deskripsi="$galeri->deskripsi"
        :breadcrumb="[['label' => 'Galeri', 'url' => url('/galeri')], ['label' => \Illuminate\Support\Str::limit($galeri->judul, 40)]]">
        <p class="mt-5 text-sm text-ink-muted">{{ $galeri->tanggal->translatedFormat('l, d F Y') }} · {{ $galeri->foto->count() }} foto
            @if ($galeri->sidang) · <a href="{{ url('/sidang/'.$galeri->sidang->slug) }}" wire:navigate class="font-semibold text-primary">{{ $galeri->sidang->judul }}</a>@endif
        </p>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            @if ($galeri->foto->isEmpty())
                <x-empty-state judul="Album ini belum berisi foto" />
            @else
                <ul class="columns-1 gap-4 sm:columns-2 lg:columns-3 [&>li]:mb-4">
                    @foreach ($galeri->foto as $n => $f)
                        <li class="break-inside-avoid">
                            <button type="button" id="foto-{{ $n }}" x-on:click="buka({{ $n }})" class="group block w-full overflow-hidden rounded-2xl bg-surface-2">
                                <span class="sr-only">Perbesar foto: {{ $f->alt_text }}</span>
                                <img src="{{ $f->url }}" alt="{{ $f->alt_text }}" loading="lazy" decoding="async" class="w-full transition-transform duration-500 group-hover:scale-[1.03] motion-reduce:group-hover:scale-100">
                            </button>
                            @if ($f->caption)<p class="mt-2 text-sm text-ink-muted">{{ $f->caption }}</p>@endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- Lightbox --}}
    <div x-cloak x-show="i !== null" x-transition.opacity class="fixed inset-0 z-50 flex flex-col bg-black/90 p-4" role="dialog" aria-modal="true" aria-label="Penampil foto" x-trap.noscroll="i !== null">
        <div class="flex items-center justify-between text-white">
            <p class="text-sm" x-text="i !== null ? (i + 1) + ' / ' + foto.length : ''"></p>
            <button type="button" x-ref="tutup" x-on:click="tutup()" class="inline-grid size-11 place-items-center rounded-full bg-white/10 hover:bg-white/20"><span class="sr-only">Tutup</span><x-ikon name="silang" /></button>
        </div>
        <div class="relative flex flex-1 items-center justify-center">
            <button type="button" x-on:click="geser(-1)" class="absolute left-0 z-10 inline-grid size-12 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20"><span class="sr-only">Sebelumnya</span><x-ikon name="chevron-kiri" /></button>
            <template x-if="i !== null">
                <figure class="max-h-full text-center">
                    <img x-bind:src="foto[i].src" x-bind:alt="foto[i].alt" class="mx-auto max-h-[78vh] rounded-xl object-contain">
                    <figcaption class="mt-3 text-sm text-white/85" x-text="foto[i].caption || foto[i].alt"></figcaption>
                </figure>
            </template>
            <button type="button" x-on:click="geser(1)" class="absolute right-0 z-10 inline-grid size-12 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20"><span class="sr-only">Berikutnya</span><x-ikon name="chevron-kanan" /></button>
        </div>
    </div>
</div>
