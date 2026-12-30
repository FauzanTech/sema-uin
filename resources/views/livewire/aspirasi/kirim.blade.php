@php
    $langkahLabel = [1 => 'Topik', 2 => 'Ceritakan', 3 => 'Kirim'];
@endphp

<div>
    <x-page-header
        bab="Kotak Aspirasi"
        judul="Ada yang mengganjal? Sampaikan saja."
        deskripsi="Tulis keluhan, kritik, atau usulan untuk kampus. Kamu bisa tetap anonim, dan kode tiket akan membantumu memantau prosesnya sampai tuntas."
        :breadcrumb="[['label' => 'Aspirasi', 'url' => url('/aspirasi')], ['label' => 'Kirim Aspirasi']]">
        <x-slot:aksi>
            <x-button variant="secondary" :href="url('/aspirasi/lacak')"><x-ikon name="tiket" /> Lacak tiket</x-button>
        </x-slot:aksi>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4.5rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-8 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">

            {{-- ==================== KARTU FORM ==================== --}}
            <div class="rounded-card border border-line bg-surface shadow-card">
                @if ($kodeTiket)
                    {{-- -------- SUKSES -------- --}}
                    <div class="p-6 text-center sm:p-10" x-data x-reveal
                         x-init="$nextTick(() => $el.querySelector('h2')?.focus())">
                        <div class="mx-auto grid size-16 place-items-center rounded-full bg-ok-soft text-ok">
                            <x-ikon name="centang" class="size-8" />
                        </div>
                        <h2 tabindex="-1" class="mt-6 text-[clamp(1.8rem,4vw,2.5rem)] outline-none">Aspirasimu sudah kami terima</h2>
                        <p class="mx-auto mt-3 max-w-[48ch] text-ink-muted">
                            Simpan kode tiket di bawah. Hanya kode ini yang bisa membuka status aspirasimu, dan kami
                            <strong class="text-ink">tidak bisa memulihkannya</strong> bila hilang.
                        </p>

                        <div x-data="{ tersalin: false }" class="mx-auto mt-8 max-w-md rounded-3xl border-2 border-dashed border-primary bg-primary-soft p-6">
                            <p class="text-sm font-semibold text-primary">Kode tiket</p>
                            <p class="mt-2 font-mono text-[clamp(1.6rem,6vw,2.25rem)] font-medium tracking-wider text-ink select-all" id="kode-tiket">{{ $kodeTiket }}</p>
                            <button type="button"
                                    x-on:click="navigator.clipboard.writeText('{{ $kodeTiket }}'); tersalin = true; setTimeout(() => tersalin = false, 2000)"
                                    class="mt-4 inline-flex min-h-10 items-center gap-2 rounded-full bg-surface px-4 text-sm font-semibold text-primary ring-1 ring-primary/30 hover:bg-bg">
                                <x-ikon name="salin" class="size-4" />
                                <span x-text="tersalin ? 'Tersalin!' : 'Salin kode'">Salin kode</span>
                            </button>
                            <span class="sr-only" aria-live="polite" x-text="tersalin ? 'Kode tiket tersalin' : ''"></span>
                        </div>

                        <div class="mt-8 flex flex-wrap justify-center gap-3">
                            <x-button :href="url('/aspirasi/lacak')"><x-ikon name="tiket" /> Lacak sekarang</x-button>
                            <x-button variant="secondary" wire:click="kirimLagi">Kirim aspirasi lain</x-button>
                        </div>
                    </div>
                @else
                    {{-- -------- STEPPER -------- --}}
                    <div class="border-b border-line px-5 py-5 sm:px-8">
                        <ol class="grid grid-cols-3 gap-2" aria-label="Langkah pengisian">
                            @foreach ($langkahLabel as $n => $label)
                                <li>
                                    <button type="button" wire:click="keLangkah({{ $n }})"
                                            @disabled($n >= $langkah)
                                            @if ($n === $langkah) aria-current="step" @endif
                                            class="group grid w-full gap-2 text-left disabled:cursor-default">
                                        <span class="h-1.5 overflow-hidden rounded-full bg-surface-2">
                                            <span @class([
                                                'block h-full rounded-full bg-primary transition-[width] duration-500 ease-(--ease-out)',
                                                'w-full' => $n <= $langkah,
                                                'w-0' => $n > $langkah,
                                            ])></span>
                                        </span>
                                        <span @class(['text-sm font-semibold', 'text-primary' => $n === $langkah, 'text-ink' => $n < $langkah, 'text-ink-muted' => $n > $langkah])>
                                            <span class="font-mono text-xs">0{{ $n }}</span> {{ $label }}
                                        </span>
                                    </button>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <form wire:submit="{{ $langkah < 3 ? 'lanjut' : 'kirim' }}" class="relative p-5 sm:p-8" novalidate
                          x-data x-on:langkah-berubah.window="$nextTick(() => $el.querySelector('[data-judul-langkah]')?.focus())">
                        <x-form.honeypot model="situs_web" />

                        @error('form')
                            <div role="alert" class="mb-6 flex gap-3 rounded-2xl bg-bad-soft p-4 text-sm font-medium text-bad">
                                <x-ikon name="peringatan" class="mt-0.5 size-5" /> {{ $message }}
                            </div>
                        @enderror

                        {{-- LANGKAH 1 --}}
                        <div @class(['grid gap-7', 'hidden' => $langkah !== 1])>
                            <div>
                                <h2 data-judul-langkah tabindex="-1" class="font-sans text-xl font-bold tracking-normal outline-none">Aspirasimu tentang apa?</h2>
                                <p class="mt-1 text-[0.95rem] text-ink-muted">Kategori menentukan komisi yang akan mengawal aspirasimu.</p>
                            </div>

                            <fieldset>
                                <legend class="sr-only">Kategori aspirasi</legend>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($this->kategori as $k)
                                        @php $dipilih = (int) $form->kategori_id === $k->id; @endphp
                                        <label wire:key="kat-{{ $k->id }}" @class([
                                            'relative flex cursor-pointer items-start gap-3 rounded-2xl border-2 p-4 transition-[border-color,background-color,transform] duration-200 hover:-translate-y-px motion-reduce:hover:translate-y-0',
                                            'border-primary bg-primary-soft' => $dipilih,
                                            'border-line bg-bg hover:border-line-strong' => ! $dipilih,
                                        ])>
                                            <input type="radio" name="kategori" value="{{ $k->id }}" wire:model.live="form.kategori_id" class="peer sr-only">
                                            <span @class(['mt-0.5 grid size-5 shrink-0 place-items-center rounded-full border-2', 'border-primary bg-primary text-on-primary' => $dipilih, 'border-line-strong' => ! $dipilih])>
                                                @if ($dipilih)<x-ikon name="centang" class="size-3" />@endif
                                            </span>
                                            <span class="leading-snug">
                                                <span class="block font-semibold">{{ $k->nama }}</span>
                                                @if ($k->komisiDefault)
                                                    <span class="mt-0.5 block text-sm text-ink-muted">Dikawal {{ $k->komisiDefault->namaDanBidang()[0] }}</span>
                                                @endif
                                            </span>
                                            <span class="pointer-events-none absolute inset-0 rounded-2xl peer-focus-visible:ring-4 peer-focus-visible:ring-primary-soft"></span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('form.kategori_id')
                                    <p class="mt-2 flex items-start gap-1.5 text-sm font-medium text-bad" role="alert"><x-ikon name="peringatan" class="mt-0.5 size-4" /> {{ $message }}</p>
                                @enderror
                            </fieldset>

                            <x-form.field name="form.fakultas_id" label="Program studi" hint="Membantu komisi memetakan masalah per program studi. Boleh dikosongkan.">
                                <x-form.select name="form.fakultas_id" wire:model="form.fakultas_id" :options="$this->fakultas" placeholder="Tidak disebutkan" />
                            </x-form.field>
                        </div>

                        {{-- LANGKAH 2 --}}
                        <div @class(['grid gap-6', 'hidden' => $langkah !== 2])>
                            <div>
                                <h2 data-judul-langkah tabindex="-1" class="font-sans text-xl font-bold tracking-normal outline-none">Ceritakan yang terjadi</h2>
                                <p class="mt-1 text-[0.95rem] text-ink-muted">Semakin spesifik (apa, di mana, sejak kapan), semakin cepat bisa ditindaklanjuti.</p>
                            </div>

                            <x-form.field name="form.judul" label="Judul singkat" :wajib="true" hint="Contoh: AC ruang kuliah Gedung B lantai 3 mati sejak awal semester">
                                <x-form.input name="form.judul" wire:model.blur="form.judul" maxlength="120" placeholder="Tulis inti masalahnya dalam satu kalimat" />
                            </x-form.field>

                            <x-form.field name="form.isi" label="Isi aspirasi" :wajib="true" hint="Hindari menyebut nama orang secara langsung. Fokus pada masalah dan usulan solusinya.">
                                <x-form.textarea name="form.isi" wire:model.blur="form.isi" :maks="3000" rows="7" placeholder="Jelaskan kondisinya, dampaknya ke mahasiswa, dan harapanmu…" />
                            </x-form.field>

                            <x-form.field name="form.lampiran" label="Lampiran" hint="Foto atau PDF, maksimal 3 file @ 5 MB. Metadata lokasi pada foto otomatis dihapus.">
                                <label for="f-lampiran"
                                       x-data="{ seret: false }"
                                       x-on:dragover.prevent="seret = true" x-on:dragleave="seret = false" x-on:drop="seret = false"
                                       x-bind:class="seret ? 'border-primary bg-primary-soft' : 'border-line-strong bg-bg'"
                                       class="relative flex cursor-pointer flex-col items-center gap-2 rounded-2xl border-2 border-dashed px-6 py-8 text-center transition-colors hover:border-primary">
                                    <x-ikon name="klip" class="size-6 text-primary" />
                                    <span class="font-semibold">Pilih atau seret file ke sini</span>
                                    <span class="text-sm text-ink-muted">JPG, PNG, WebP, PDF</span>
                                    <input id="f-lampiran" type="file" multiple accept=".jpg,.jpeg,.png,.webp,.pdf" wire:model="form.lampiran" class="absolute inset-0 cursor-pointer opacity-0">
                                </label>
                                <div wire:loading wire:target="form.lampiran" class="text-sm text-ink-muted">Mengunggah…</div>
                                @error('form.lampiran.*')
                                    <p class="flex items-start gap-1.5 text-sm font-medium text-bad" role="alert"><x-ikon name="peringatan" class="mt-0.5 size-4" /> {{ $message }}</p>
                                @enderror
                                @if ($form->lampiran)
                                    <ul class="mt-1 grid gap-2">
                                        @foreach ($form->lampiran as $i => $file)
                                            <li wire:key="lamp-{{ $i }}" class="flex items-center justify-between gap-3 rounded-xl bg-surface-2 px-3 py-2 text-sm">
                                                <span class="flex min-w-0 items-center gap-2">
                                                    <x-ikon :name="str_contains((string) $file->getMimeType(), 'pdf') ? 'dokumen' : 'foto'" class="size-4 text-ink-muted" />
                                                    <span class="truncate">Lampiran {{ $i + 1 }} · {{ number_format($file->getSize() / 1024, 0, ',', '.') }} KB</span>
                                                </span>
                                                <button type="button" wire:click="hapusLampiran({{ $i }})" class="inline-grid size-8 place-items-center rounded-full hover:bg-bad-soft hover:text-bad">
                                                    <span class="sr-only">Hapus lampiran {{ $i + 1 }}</span><x-ikon name="silang" class="size-4" />
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </x-form.field>
                        </div>

                        {{-- LANGKAH 3 --}}
                        <div @class(['grid gap-6', 'hidden' => $langkah !== 3])>
                            <div>
                                <h2 data-judul-langkah tabindex="-1" class="font-sans text-xl font-bold tracking-normal outline-none">Mau kirim sebagai siapa?</h2>
                                <p class="mt-1 text-[0.95rem] text-ink-muted">Mode anonim aktif secara bawaan. Matikan hanya bila kamu ingin dihubungi.</p>
                            </div>

                            <label class="flex cursor-pointer items-start gap-4 rounded-2xl border border-line bg-bg p-4">
                                <span class="relative mt-0.5 inline-flex shrink-0">
                                    <input type="checkbox" wire:model.live="form.is_anonim" class="peer sr-only" role="switch">
                                    <span class="h-7 w-12 rounded-full bg-line-strong transition-colors peer-checked:bg-primary peer-focus-visible:ring-4 peer-focus-visible:ring-primary-soft"></span>
                                    <span class="absolute top-1 left-1 size-5 rounded-full bg-white shadow transition-transform duration-200 peer-checked:translate-x-5"></span>
                                </span>
                                <span>
                                    <span class="flex items-center gap-2 font-semibold"><x-ikon name="gembok" class="size-4 text-primary" /> Kirim secara anonim</span>
                                    <span class="mt-1 block text-sm text-ink-muted">Nama, NIM, dan kontak tidak diminta dan tidak disimpan. Kami juga tidak mencatat alamat IP-mu.</span>
                                </span>
                            </label>

                            @unless ($form->is_anonim)
                                <div class="grid gap-5 sm:grid-cols-2" wire:transition>
                                    <x-form.field name="form.nama_pengirim" label="Nama lengkap" :wajib="true" class="sm:col-span-2">
                                        <x-form.input name="form.nama_pengirim" wire:model.blur="form.nama_pengirim" autocomplete="name" />
                                    </x-form.field>
                                    <x-form.field name="form.nim_pengirim" label="NIM" :wajib="true">
                                        <x-form.input name="form.nim_pengirim" wire:model.blur="form.nim_pengirim" inputmode="numeric" />
                                    </x-form.field>
                                    <x-form.field name="form.email_pengirim" label="Email" hint="Untuk dihubungi bila perlu klarifikasi.">
                                        <x-form.input name="form.email_pengirim" type="email" wire:model.blur="form.email_pengirim" autocomplete="email" />
                                    </x-form.field>
                                    <x-form.field name="form.no_hp_pengirim" label="Nomor HP / WhatsApp">
                                        <x-form.input name="form.no_hp_pengirim" type="tel" wire:model.blur="form.no_hp_pengirim" autocomplete="tel" placeholder="08…" />
                                    </x-form.field>
                                    <x-form.field name="form.angkatan_pengirim" label="Angkatan">
                                        <x-form.input name="form.angkatan_pengirim" type="number" wire:model.blur="form.angkatan_pengirim" inputmode="numeric" />
                                    </x-form.field>
                                </div>
                            @endunless

                            {{-- Ringkasan sebelum kirim --}}
                            <div class="rounded-2xl bg-surface-2 p-5 text-[0.95rem]">
                                <p class="text-sm font-semibold text-ink-muted">Ringkasan</p>
                                <dl class="mt-3 grid gap-2">
                                    <div class="flex gap-3"><dt class="w-24 shrink-0 text-ink-muted">Kategori</dt><dd class="font-medium">{{ $this->kategori->firstWhere('id', (int) $form->kategori_id)?->nama ?? '—' }}</dd></div>
                                    <div class="flex gap-3"><dt class="w-24 shrink-0 text-ink-muted">Judul</dt><dd class="font-medium">{{ $form->judul ?: '—' }}</dd></div>
                                    <div class="flex gap-3"><dt class="w-24 shrink-0 text-ink-muted">Lampiran</dt><dd class="font-medium">{{ count($form->lampiran) }} file</dd></div>
                                    <div class="flex gap-3"><dt class="w-24 shrink-0 text-ink-muted">Pengirim</dt><dd class="font-medium">{{ $form->is_anonim ? 'Anonim' : ($form->nama_pengirim ?: '—') }}</dd></div>
                                </dl>
                            </div>

                            <x-form.field name="form.setuju">
                                <label class="flex cursor-pointer items-start gap-3 text-[0.95rem]">
                                    <input type="checkbox" wire:model="form.setuju" class="mt-1 size-5 shrink-0 rounded border-line-strong accent-(--primary)">
                                    <span>Aspirasi ini saya tulis dengan jujur, tidak memuat fitnah, ujaran kebencian, atau data pribadi orang lain.</span>
                                </label>
                            </x-form.field>
                        </div>

                        {{-- Navigasi langkah --}}
                        <div class="mt-8 flex items-center justify-between gap-3 border-t border-line pt-6">
                            @if ($langkah > 1)
                                <x-button variant="ghost" wire:click="kembali"><x-ikon name="panah-kiri" /> Kembali</x-button>
                            @else
                                <span class="text-sm text-ink-muted">Langkah {{ $langkah }} dari 3</span>
                            @endif

                            <x-button type="submit" :variant="$langkah < 3 ? 'primary' : 'accent'" wire:loading.attr="disabled" wire:target="lanjut,kirim,form.lampiran">
                                <span wire:loading.remove wire:target="lanjut,kirim">
                                    {{ $langkah < 3 ? 'Lanjut' : 'Kirim aspirasi' }}
                                </span>
                                <span wire:loading wire:target="lanjut,kirim">Memproses…</span>
                                <x-ikon :name="$langkah < 3 ? 'panah-kanan' : 'kirim'" />
                            </x-button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- ==================== SAMPING ==================== --}}
            <aside class="grid gap-5 lg:sticky lg:top-24">
                <div x-data x-reveal class="rounded-card bg-panel p-6 text-white">
                    <x-ikon name="perisai" class="size-7 text-accent" />
                    <h2 class="mt-4 font-sans text-lg font-bold tracking-normal text-white">Anonim beneran</h2>
                    <ul class="mt-3 grid gap-2.5 text-[0.95rem] opacity-90">
                        <li class="flex gap-2"><x-ikon name="centang" class="mt-1 size-4 text-accent" /> Tidak ada pencatatan IP atau perangkat.</li>
                        <li class="flex gap-2"><x-ikon name="centang" class="mt-1 size-4 text-accent" /> Metadata lokasi foto dihapus otomatis.</li>
                        <li class="flex gap-2"><x-ikon name="centang" class="mt-1 size-4 text-accent" /> Isi aspirasi hanya dibaca komisi terkait.</li>
                    </ul>
                </div>

                <div x-data x-reveal="80" class="rounded-card border border-line bg-surface p-6">
                    <h2 class="font-sans text-lg font-bold tracking-normal">Setelah dikirim</h2>
                    <ol class="mt-4 grid gap-4">
                        @foreach ([['Diterima', 'Diteruskan ke komisi sesuai kategori.'], ['Dikaji', 'Komisi menghimpun data dan mengkaji.'], ['Ditindaklanjuti', 'Dibawa ke pihak terkait dan dikawal.'], ['Selesai', 'Hasilnya diumumkan lewat tiketmu.']] as $i => [$judul, $ket])
                            <li class="flex gap-3">
                                <span class="grid size-7 shrink-0 place-items-center rounded-full bg-primary-soft font-mono text-xs font-medium text-primary">{{ $i + 1 }}</span>
                                <span class="leading-snug"><span class="block font-semibold">{{ $judul }}</span><span class="text-sm text-ink-muted">{{ $ket }}</span></span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </aside>
        </div>
    </section>
</div>
