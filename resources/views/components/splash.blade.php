{{--
    Layar pembuka (loading) sekali per sesi, ala referensi BEM UNS: kata besar
    dengan huruf serif miring bercampur grotesk, garis progres, lalu tirai naik.
    Ditampilkan hanya bila <html> punya class "splash" (diatur skrip di <head>),
    jadi tidak muncul tanpa JS, saat wire:navigate, atau untuk reduced-motion.
--}}
@php
    $kata = 'SUARAKAN';
    $miring = [0, 1]; // huruf ke-0 & 1 memakai serif miring
@endphp

<div class="splash-layar" aria-hidden="true">
    <div class="text-center">
        <p class="font-display text-[clamp(3.2rem,13vw,9rem)] leading-none font-light tracking-[-0.04em]">
            @foreach (mb_str_split($kata) as $i => $h)
                <span class="splash-huruf {{ in_array($i, $miring, true) ? 'serif-aksen font-semibold' : ($i > 5 ? 'font-extralight opacity-60' : 'font-black') }}" style="--i: {{ $i }}">{{ $h }}</span>
            @endforeach
        </p>
        <div class="mx-auto mt-6 h-0.5 w-48 overflow-hidden rounded-full bg-white/10">
            <div class="splash-garis h-full w-full bg-[#F5C542]"></div>
        </div>
        <p class="splash-sub mt-4 text-xs font-semibold tracking-[0.3em] text-white/60">{{ \Illuminate\Support\Str::upper(config('sema.nama_pendek')) }} · {{ cache()->remember('splash.periode', 3600, fn () => \App\Models\Periode::query()->where('is_aktif', true)->value('nama')) ?? now()->year }}</p>
    </div>
</div>
