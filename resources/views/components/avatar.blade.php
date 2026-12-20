{{--
    Foto anggota, atau inisial bila belum ada foto.
    Ukuran diatur dari luar lewat class (mis. size-16 / w-full aspect-[4/5]).
--}}
@props([
    'anggota',
    'rounded' => 'rounded-2xl',
])

@if ($anggota->foto_url)
    <img src="{{ $anggota->foto_url }}"
         alt="Foto {{ $anggota->nama }}"
         loading="lazy" decoding="async"
         {{ $attributes->class("object-cover bg-surface-2 {$rounded}") }}>
@else
    <div role="img" aria-label="Inisial {{ $anggota->nama }}"
         {{ $attributes->class("grid place-items-center bg-primary-soft font-display font-semibold text-primary {$rounded}") }}>
        <span aria-hidden="true">{{ $anggota->inisial }}</span>
    </div>
@endif
