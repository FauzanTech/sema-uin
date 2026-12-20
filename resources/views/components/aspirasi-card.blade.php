@props(['aspirasi'])

<x-card :href="url('/aspirasi/ditindaklanjuti/'.$aspirasi->public_id)" {{ $attributes->class('flex h-full flex-col') }}>
    <div class="flex flex-wrap items-center gap-2">
        <x-status-badge :status="$aspirasi->status" />
        <x-badge variant="outline" :dot="false">{{ $aspirasi->kategori->nama }}</x-badge>
    </div>
    <h3 class="mt-4 font-sans text-[1.08rem] font-bold leading-snug tracking-normal">{{ $aspirasi->judul }}</h3>
    <p class="mt-2 line-clamp-4 text-[0.95rem] leading-relaxed text-ink-muted">{{ $aspirasi->ringkasan_publik }}</p>
    <p class="mt-auto flex flex-wrap items-center gap-x-2 pt-5 text-sm text-ink-muted">
        @if ($aspirasi->komisi)<span>Komisi {{ $aspirasi->komisi->singkatan }}</span><span aria-hidden="true">·</span>@endif
        @if ($aspirasi->fakultas)<span>{{ $aspirasi->fakultas->singkatan }}</span><span aria-hidden="true">·</span>@endif
        <span>diperbarui {{ $aspirasi->status_changed_at?->diffForHumans() }}</span>
    </p>
</x-card>
