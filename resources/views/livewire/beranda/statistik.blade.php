<div class="grid grid-cols-2 gap-px overflow-hidden rounded-card border border-line bg-line lg:grid-cols-4">
    @foreach ([
        ['berita_terbit', 'Berita terbit'],
        ['opini_terbit', 'Opini mahasiswa'],
        ['regulasi_terbit', 'Dokumen Law & Track'],
        ['aspirasi_masuk', 'Aspirasi masuk'],
    ] as $i => [$kunci, $label])
        <x-stat-counter :nilai="$angka[$kunci]" :label="$label" class="bg-surface p-6 sm:p-8" />
    @endforeach

    @if ($periode)
        <p class="col-span-full bg-surface px-6 py-3 text-sm text-ink-muted sm:px-8">
            Periode {{ $periode->nama }} · {{ $angka['aspirasi_ditindaklanjuti'] }} aspirasi sudah ditindaklanjuti
        </p>
    @endif
</div>
