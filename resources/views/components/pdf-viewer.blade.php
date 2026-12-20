{{--
    Pratinjau PDF (iframe, lazy) + tombol unduh. Di layar kecil, iframe PDF
    sering tidak didukung browser HP, jadi ditampilkan kartu tautan saja.
--}}
@props([
    'src',
    'unduh' => null,
    'judul' => 'Dokumen',
    'info' => null,
])

<div {{ $attributes->class('overflow-hidden rounded-card border border-line bg-surface') }}>
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-3">
        <div class="flex min-w-0 items-center gap-3">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-bad-soft text-bad"><x-ikon name="dokumen" /></span>
            <div class="min-w-0 leading-tight">
                <p class="truncate font-semibold">{{ $judul }}</p>
                @if ($info)<p class="text-sm text-ink-muted">{{ $info }}</p>@endif
            </div>
        </div>
        <div class="flex gap-2">
            <x-button variant="secondary" size="sm" :href="$src" :navigate="false" target="_blank" rel="noopener">
                <x-ikon name="perbesar" /> Buka
            </x-button>
            @if ($unduh)
                <x-button variant="primary" size="sm" :href="$unduh" :navigate="false">
                    <x-ikon name="unduh" /> Unduh PDF
                </x-button>
            @endif
        </div>
    </div>

    <div class="hidden bg-surface-2 md:block">
        <iframe src="{{ $src }}#view=FitH" title="Pratinjau {{ $judul }}" loading="lazy" class="h-[78vh] w-full"></iframe>
    </div>
    <p class="px-5 py-6 text-sm text-ink-muted md:hidden">
        Pratinjau PDF paling nyaman dibuka di layar besar. Di HP, ketuk <strong>Buka</strong> atau <strong>Unduh PDF</strong>.
    </p>
</div>
