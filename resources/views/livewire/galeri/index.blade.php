<div>
    <x-page-header bab="Galeri" judul="Jejak kerja yang terdokumentasi" deskripsi="Foto sidang, rapat dengar pendapat, dan kegiatan Senat Mahasiswa." :breadcrumb="[['label' => 'Galeri']]" />

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            @if ($daftar->isEmpty())
                <x-empty-state judul="Belum ada album" />
            @else
                <div class="grid auto-rows-[15rem] gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($daftar as $g)
                        <a href="{{ url('/galeri/'.$g->slug) }}" wire:navigate wire:key="g-{{ $g->id }}" x-data x-reveal="{{ ($loop->index % 3) * 70 }}"
                           @class(['group relative block overflow-hidden rounded-card bg-primary-soft no-underline', 'sm:col-span-2 sm:row-span-2' => $loop->first && $daftar->onFirstPage()])>
                            @if ($g->sampul)
                                <img src="{{ $g->sampul->url }}" alt="{{ $g->sampul->alt_text }}" loading="lazy" decoding="async" class="size-full object-cover transition-transform duration-700 group-hover:scale-105 motion-reduce:group-hover:scale-100">
                            @else
                                <div class="grid size-full place-items-center text-primary/40"><x-ikon name="foto" class="size-12" /></div>
                            @endif
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-5 pt-16 text-white">
                                <p class="text-sm opacity-85">{{ $g->tanggal->translatedFormat('d F Y') }} · {{ $g->foto_count }} foto</p>
                                <p class="mt-1 text-lg font-semibold leading-snug">{{ $g->judul }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-10">{{ $daftar->links('pagination.sema') }}</div>
            @endif
        </div>
    </section>
</div>
