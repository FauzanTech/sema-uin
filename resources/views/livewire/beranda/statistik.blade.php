<div class="grid grid-cols-2 gap-px overflow-hidden rounded-card border border-line bg-line lg:grid-cols-4">
    @foreach ([
        ['aspirasi_masuk', 'Aspirasi masuk'],
        ['aspirasi_ditindaklanjuti', 'Aspirasi ditindaklanjuti'],
        ['regulasi_terbit', 'Regulasi ditetapkan'],
        ['sidang_digelar', 'Sidang & rapat digelar'],
    ] as $i => [$kunci, $label])
        <x-stat-counter :nilai="$angka[$kunci]" :label="$label" class="bg-surface p-6 sm:p-8" />
    @endforeach

    @if ($periode)
        <p class="col-span-full bg-surface px-6 py-3 text-sm text-ink-muted sm:px-8">
            Periode {{ $periode->nama }} · diperbarui setiap 10 menit
        </p>
    @endif
</div>
