{{-- Kartu pengurus sederhana: foto, nama, jabatan. --}}
@props(['keanggotaan', 'jabatan' => null, 'eager' => false])

@php $a = $keanggotaan->anggota; @endphp

<figure {{ $attributes->class('group kartu-cetak relative overflow-hidden rounded-card border border-line bg-surface') }}>
    <div class="aspect-[4/5] overflow-hidden bg-primary-soft">
        @if ($a->foto_url)
            <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async"
                 class="size-full object-cover object-top transition-transform duration-500 group-hover:scale-[1.07] motion-reduce:group-hover:scale-100">
        @else
            <div class="grid size-full place-items-center font-display text-6xl font-extrabold text-primary/50" role="img" aria-label="Foto {{ $a->nama }} belum tersedia">
                <span aria-hidden="true">{{ $a->inisial }}</span>
            </div>
        @endif
    </div>
    <figcaption class="p-4">
        <p class="leading-snug font-bold">{{ $a->nama }}</p>
        <p class="mt-1 text-sm text-ink-muted">{{ $jabatan ?? $keanggotaan->jabatan->label() }}</p>
        @if ($a->tautanSosial())
            <p class="mt-2 flex gap-3">
                @foreach ($a->tautanSosial() as $label => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="text-sm font-semibold text-primary">{{ $label }}<span class="sr-only"> {{ $a->nama }}</span></a>
                @endforeach
            </p>
        @endif
    </figcaption>
</figure>
