<div>
    <x-page-header
        bab="Kirim Opini"
        judul="Tulis. Kami *terbitkan*."
        deskripsi="Bagikan pandanganmu di Rubrik Opini. Tulis langsung di sini atau unggah naskah yang sudah jadi."
        :breadcrumb="[['label' => 'Rubrik Opini', 'url' => route('opini.index')], ['label' => 'Kirim Opini']]" />

    <section class="py-[clamp(2.5rem,6vw,4.5rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-8 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
            <div class="rounded-card border border-line bg-surface p-5 shadow-card sm:p-8">
                @if ($terkirim)
                    <div class="py-10 text-center" x-data x-init="$nextTick(() => $el.querySelector('h2')?.focus())">
                        <div class="mx-auto grid size-16 place-items-center rounded-full bg-ok-soft text-ok"><x-ikon name="centang" class="size-8" /></div>
                        <h2 tabindex="-1" class="mt-6 text-[clamp(1.8rem,4vw,2.5rem)] outline-none">Opinimu sudah kami terima</h2>
                        <p class="mx-auto mt-3 max-w-[48ch] text-ink-muted">Redaksi akan meninjau dulu. Kalau lolos, tulisanmu tampil di Rubrik Opini atas namamu.</p>
                        <div class="mt-8 flex flex-wrap justify-center gap-3">
                            <x-button :href="route('opini.index')">Baca Rubrik Opini</x-button>
                            <x-button variant="secondary" wire:click="$set('terkirim', false)">Kirim opini lain</x-button>
                        </div>
                    </div>
                @else
                    <form wire:submit="kirim" class="relative grid gap-6 sm:grid-cols-2" novalidate>
                        <x-form.honeypot model="situs_web" />
                        @error('form')<div role="alert" class="rounded-2xl bg-bad-soft p-4 text-sm font-medium text-bad sm:col-span-2">{{ $message }}</div>@enderror

                        <x-form.field name="form.penulis" label="Nama lengkap" :wajib="true"><x-form.input name="form.penulis" wire:model.blur="form.penulis" autocomplete="name" /></x-form.field>
                        <x-form.field name="form.keterangan_penulis" label="Jurusan / program studi" :wajib="true"><x-form.input name="form.keterangan_penulis" wire:model.blur="form.keterangan_penulis" placeholder="Mis. Mahasiswa Hukum Tata Negara" /></x-form.field>
                        <x-form.field name="form.judul" label="Judul opini" :wajib="true" class="sm:col-span-2"><x-form.input name="form.judul" wire:model.blur="form.judul" maxlength="200" /></x-form.field>
                        <x-form.field name="form.kategori" label="Topik"><x-form.select name="form.kategori" wire:model="form.kategori" :options="array_combine(\App\Models\Opini::KATEGORI, \App\Models\Opini::KATEGORI)" placeholder="Pilih topik" /></x-form.field>
                        <x-form.field name="form.kontak_penulis" label="WhatsApp atau email" hint="Hanya untuk redaksi, tidak ditampilkan."><x-form.input name="form.kontak_penulis" wire:model.blur="form.kontak_penulis" /></x-form.field>

                        <x-form.field name="form.isi" label="Isi opini" class="sm:col-span-2" hint="Wajib diisi bila tidak mengunggah naskah. Pisahkan paragraf dengan baris kosong.">
                            <x-form.textarea name="form.isi" wire:model.blur="form.isi" :maks="30000" rows="12" />
                        </x-form.field>

                        @foreach ([['naskah', 'Naskah (PDF, DOC, DOCX)', '.pdf,.doc,.docx', 'Maksimal 10 MB.'], ['foto', 'Foto penulis', '.jpg,.jpeg,.png,.webp', 'JPG, PNG, atau WebP, maksimal 4 MB.']] as [$nama, $label, $terima, $petunjuk])
                            <x-form.field :name="'form.'.$nama" :label="$label" :hint="$petunjuk">
                                @if ($form->{$nama})
                                    <div class="flex min-h-14 items-center justify-between gap-3 rounded-2xl bg-surface-2 px-4 text-sm">
                                        <span class="min-w-0 truncate">{{ $form->{$nama}->getClientOriginalName() }}</span>
                                        <button type="button" wire:click="hapus('{{ $nama }}')" class="inline-grid size-9 shrink-0 place-items-center rounded-full hover:bg-bad-soft hover:text-bad"><span class="sr-only">Hapus {{ $label }}</span><x-ikon name="silang" class="size-4" /></button>
                                    </div>
                                @else
                                    <input id="f-form-{{ $nama }}" type="file" accept="{{ $terima }}" wire:model="form.{{ $nama }}" aria-describedby="f-form-{{ $nama }}-hint"
                                           class="block w-full rounded-2xl border border-dashed border-line-strong bg-bg p-3 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-primary file:px-4 file:py-2 file:font-semibold file:text-on-primary">
                                    <span wire:loading wire:target="form.{{ $nama }}" class="text-sm text-ink-muted">Mengunggah…</span>
                                @endif
                            </x-form.field>
                        @endforeach

                        <x-form.field name="form.setuju" class="sm:col-span-2">
                            <label class="flex cursor-pointer items-start gap-3 text-[0.95rem]">
                                <input type="checkbox" wire:model="form.setuju" class="mt-1 size-5 shrink-0 accent-(--primary)">
                                <span>Tulisan ini karya saya sendiri, dan saya setuju nama serta tulisan saya diterbitkan di situs ini.</span>
                            </label>
                        </x-form.field>

                        <div class="border-t border-line pt-6 sm:col-span-2">
                            <x-button type="submit" variant="accent" size="lg" wire:loading.attr="disabled" wire:target="kirim,form.naskah,form.foto">
                                <span wire:loading.remove wire:target="kirim">Kirim opini</span><span wire:loading wire:target="kirim">Mengirim…</span> <x-ikon name="kirim" />
                            </x-button>
                        </div>
                    </form>
                @endif
            </div>

            <aside class="grid gap-5 lg:sticky lg:top-24">
                <div class="rounded-card bg-panel p-6 text-white">
                    <x-ikon name="pena" class="size-7 text-accent" />
                    <h2 class="mt-4 font-sans text-lg font-bold tracking-normal text-white">Sebelum mengirim</h2>
                    <ul class="mt-3 grid gap-2.5 text-[0.95rem]">
                        @foreach (['Angkat isu hukum, sosial, keagamaan, atau kampus.', 'Sebutkan sumber bila mengutip data atau pendapat orang.', 'Kritik kebijakannya, bukan menyerang pribadi.'] as $t)
                            <li class="flex gap-2"><x-ikon name="centang" class="mt-1 size-4 text-accent" /> {{ $t }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="rounded-card border border-line bg-surface p-6">
                    <h2 class="font-sans text-lg font-bold tracking-normal">Ingin tetap anonim?</h2>
                    <p class="mt-2 text-[0.95rem] text-ink-muted">Opini terbit dengan nama penulis. Kalau ingin menyampaikan masalah tanpa identitas, pakai aspirasi.</p>
                    <a href="{{ url('/aspirasi') }}" wire:navigate class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-primary">Kirim aspirasi <x-ikon name="panah-kanan" class="size-4" /></a>
                </div>
            </aside>
        </div>
    </section>
</div>
