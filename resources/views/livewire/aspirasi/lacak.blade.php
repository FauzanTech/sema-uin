<div>
    <x-page-header
        bab="Lacak Tiket"
        judul="Sudah sampai mana aspirasimu?"
        deskripsi="Masukkan kode tiket yang kamu terima saat mengirim aspirasi. Kode tidak pernah ditampilkan di alamat halaman, jadi aman dibuka di perangkat bersama."
        :breadcrumb="[['label' => 'Aspirasi', 'url' => url('/aspirasi')], ['label' => 'Lacak Tiket']]" />

    <section class="py-[clamp(2.5rem,6vw,4.5rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-8 lg:grid-cols-[22rem_minmax(0,1fr)] lg:items-start">
            <form wire:submit="lacak" class="rounded-card border border-line bg-surface p-6 shadow-card lg:sticky lg:top-24" novalidate>
                <x-form.field name="kode" label="Kode tiket" :wajib="true" hint="Huruf O dan I otomatis dibaca sebagai 0 dan 1.">
                    <x-form.input name="kode" wire:model="kode" ikon="tiket" placeholder="ASP-26-XXXXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" class="font-mono uppercase tracking-wider" />
                </x-form.field>
                <x-button type="submit" class="mt-5 w-full" wire:loading.attr="disabled" wire:target="lacak">
                    <span wire:loading.remove wire:target="lacak" class="inline-flex items-center gap-2"><x-ikon name="cari" /> Lacak</span>
                    <span wire:loading wire:target="lacak">Mencari…</span>
                </x-button>
                <p class="mt-5 text-sm text-ink-muted">Belum punya tiket? <a href="{{ url('/aspirasi') }}" wire:navigate class="font-semibold text-primary">Kirim aspirasi</a></p>
            </form>

            <div aria-live="polite">
                <div wire:loading.delay wire:target="lacak" class="grid gap-4 rounded-card border border-line bg-surface p-6">
                    <x-skeleton class="h-6 w-2/3" />
                    <x-skeleton class="h-4 w-1/3" />
                    <x-skeleton class="mt-4 h-40 w-full" />
                </div>

                <div wire:loading.remove wire:target="lacak">
                    @if ($a = $this->aspirasi)
                        <article x-data x-reveal class="rounded-card border border-line bg-surface">
                            <div class="border-b border-line p-6 sm:p-8">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$a->status" />
                                    <x-badge variant="outline" :dot="false">{{ $a->kategori->nama }}</x-badge>
                                    <span class="font-mono text-sm text-ink-muted">{{ $kode }}</span>
                                </div>
                                <h2 class="mt-4 font-sans text-[clamp(1.3rem,3vw,1.65rem)] font-bold leading-snug tracking-normal">{{ $a->judul }}</h2>
                                <dl class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm text-ink-muted">
                                    <div class="flex items-center gap-1.5"><x-ikon name="kalender" class="size-4" /><dt class="sr-only">Dikirim</dt><dd>{{ $a->created_at->translatedFormat('d F Y') }}</dd></div>
                                    @if ($a->komisi)
                                        <div class="flex items-center gap-1.5"><x-ikon name="grup" class="size-4" /><dt class="sr-only">Ditangani</dt><dd>{{ $a->komisi->namaDanBidang()[0] }}</dd></div>
                                    @endif
                                    <div class="flex items-center gap-1.5"><x-ikon name="gembok" class="size-4" /><dt class="sr-only">Pengirim</dt><dd>{{ $a->is_anonim ? 'Anonim' : 'Beridentitas' }}</dd></div>
                                </dl>
                                <details class="group mt-5">
                                    <summary class="inline-flex cursor-pointer list-none items-center gap-1 text-sm font-semibold text-primary">
                                        Lihat isi aspirasi <x-ikon name="chevron-bawah" class="size-4 transition-transform group-open:rotate-180" />
                                    </summary>
                                    <p class="mt-3 whitespace-pre-line rounded-2xl bg-surface-2 p-4 text-[0.95rem] leading-relaxed">{{ $a->isi }}</p>
                                </details>
                            </div>

                            <div class="grid gap-8 p-6 sm:p-8 md:grid-cols-2">
                                <div>
                                    <h3 class="mb-5 font-sans text-base font-bold tracking-normal">Perjalanan aspirasi</h3>
                                    <x-timeline :aspirasi="$a" />
                                </div>
                                <div>
                                    <h3 class="mb-5 font-sans text-base font-bold tracking-normal">Tanggapan resmi</h3>
                                    @forelse ($a->tanggapanPublik as $t)
                                        <div class="mb-3 rounded-2xl border border-line bg-bg p-4">
                                            <p class="text-[0.95rem] leading-relaxed whitespace-pre-line">{{ $t->isi }}</p>
                                            <p class="mt-2 text-xs text-ink-muted">SEMA · {{ $t->created_at->translatedFormat('d M Y') }}</p>
                                        </div>
                                    @empty
                                        <x-empty-state judul="Belum ada tanggapan">Tanggapan resmi akan muncul di sini setelah komisi selesai mengkaji.</x-empty-state>
                                    @endforelse
                                </div>
                            </div>

                            <div class="flex justify-end border-t border-line px-6 py-4 sm:px-8">
                                <x-button variant="ghost" size="sm" wire:click="ulang">Lacak tiket lain</x-button>
                            </div>
                        </article>
                    @else
                        <div class="grid place-items-center rounded-card border border-dashed border-line-strong px-6 py-16 text-center">
                            <span class="grid size-14 place-items-center rounded-2xl bg-primary-soft text-primary"><x-ikon name="tiket" class="size-7" /></span>
                            <p class="mt-5 font-semibold">Hasil pelacakan akan muncul di sini</p>
                            <p class="mt-1 max-w-[40ch] text-[0.95rem] text-ink-muted">Kamu akan melihat timeline status lengkap beserta tanggapan resmi dari SEMA.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
