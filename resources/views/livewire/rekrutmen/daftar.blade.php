@php $label = [1 => 'Data diri', 2 => 'Pilihan & motivasi', 3 => 'Berkas & kirim']; @endphp

<div>
    <x-page-header bab="Formulir Pendaftaran" :judul="$rekrutmen->judul"
        :breadcrumb="[['label' => 'Open Recruitment', 'url' => url('/rekrutmen')], ['label' => 'Daftar']]" />

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto w-[min(760px,100%-2.5rem)]">
            @if (! $rekrutmen->isBuka() && ! $kodePendaftaran)
                <x-empty-state judul="Pendaftaran sedang tidak dibuka">
                    {{ $rekrutmen->belumDibuka() ? 'Dibuka mulai '.$rekrutmen->buka_at->translatedFormat('d F Y, H.i').'.' : 'Pendaftaran telah ditutup pada '.$rekrutmen->tutup_at->translatedFormat('d F Y').'.' }}
                </x-empty-state>
            @elseif ($kodePendaftaran)
                <div x-data x-reveal class="rounded-card border border-line bg-surface p-8 text-center sm:p-12">
                    <div class="mx-auto grid size-16 place-items-center rounded-full bg-ok-soft text-ok"><x-ikon name="centang" class="size-8" /></div>
                    <h2 class="mt-6 text-[clamp(1.8rem,4vw,2.4rem)]">Pendaftaranmu sudah masuk!</h2>
                    <p class="mx-auto mt-3 max-w-[46ch] text-ink-muted">Panitia akan menghubungimu lewat email atau WhatsApp untuk tahap seleksi berikutnya. Simpan nomor pendaftaran ini.</p>
                    <p class="mx-auto mt-6 inline-block rounded-2xl border-2 border-dashed border-primary bg-primary-soft px-6 py-3 font-mono text-2xl tracking-wider">{{ $kodePendaftaran }}</p>
                    <div class="mt-8"><x-button variant="secondary" :href="url('/rekrutmen')">Kembali ke rekrutmen</x-button></div>
                </div>
            @else
                <div class="rounded-card border border-line bg-surface shadow-card">
                    <div class="border-b border-line px-5 py-5 sm:px-8">
                        <ol class="grid grid-cols-3 gap-2" aria-label="Langkah pendaftaran">
                            @foreach ($label as $n => $l)
                                <li>
                                    <button type="button" wire:click="keLangkah({{ $n }})" @disabled($n >= $langkah) @if ($n === $langkah) aria-current="step" @endif class="grid w-full gap-2 text-left disabled:cursor-default">
                                        <span class="h-1.5 overflow-hidden rounded-full bg-surface-2"><span class="block h-full rounded-full bg-primary transition-[width] duration-500 {{ $n <= $langkah ? 'w-full' : 'w-0' }}"></span></span>
                                        <span class="text-sm font-semibold {{ $n === $langkah ? 'text-primary' : ($n < $langkah ? 'text-ink' : 'text-ink-muted') }}"><span class="font-mono text-xs">0{{ $n }}</span> <span class="hidden sm:inline">{{ $l }}</span></span>
                                    </button>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <form wire:submit="{{ $langkah < 3 ? 'lanjut' : 'daftar' }}" class="relative grid gap-6 p-5 sm:p-8" novalidate>
                        <x-form.honeypot model="situs_web" />
                        @error('form')<div role="alert" class="rounded-2xl bg-bad-soft p-4 text-sm font-medium text-bad">{{ $message }}</div>@enderror

                        <div @class(['grid gap-5 sm:grid-cols-2', 'hidden' => $langkah !== 1])>
                            <x-form.field name="form.nama" label="Nama lengkap" :wajib="true" class="sm:col-span-2"><x-form.input name="form.nama" wire:model.blur="form.nama" autocomplete="name" /></x-form.field>
                            <x-form.field name="form.nim" label="NIM" :wajib="true"><x-form.input name="form.nim" wire:model.blur="form.nim" inputmode="numeric" /></x-form.field>
                            <x-form.field name="form.angkatan" label="Angkatan" :wajib="true"><x-form.input name="form.angkatan" type="number" wire:model.blur="form.angkatan" min="{{ now()->year - 7 }}" max="{{ now()->year }}" /></x-form.field>
                            <x-form.field name="form.email" label="Email" :wajib="true"><x-form.input name="form.email" type="email" wire:model.blur="form.email" autocomplete="email" /></x-form.field>
                            <x-form.field name="form.no_hp" label="Nomor WhatsApp" :wajib="true"><x-form.input name="form.no_hp" type="tel" wire:model.blur="form.no_hp" placeholder="08…" autocomplete="tel" /></x-form.field>
                            <x-form.field name="form.fakultas_id" label="Fakultas" :wajib="true"><x-form.select name="form.fakultas_id" wire:model.blur="form.fakultas_id" :options="$this->fakultas" /></x-form.field>
                            <x-form.field name="form.prodi" label="Program studi" :wajib="true"><x-form.input name="form.prodi" wire:model.blur="form.prodi" /></x-form.field>
                        </div>

                        <div @class(['grid gap-5', 'hidden' => $langkah !== 2])>
                            <x-form.field name="form.pilihan_komisi_1_id" label="Pilihan komisi pertama" :wajib="true">
                                <div class="grid gap-3 sm:grid-cols-3">
                                    @foreach ($this->komisi as $k)
                                        <label class="cursor-pointer rounded-2xl border-2 p-4 transition-colors {{ (int) $form->pilihan_komisi_1_id === $k->id ? 'border-primary bg-primary-soft' : 'border-line hover:border-line-strong' }}">
                                            <input type="radio" class="sr-only" value="{{ $k->id }}" wire:model.live="form.pilihan_komisi_1_id">
                                            <span class="font-display text-3xl font-semibold text-primary">{{ $k->singkatan }}</span>
                                            <span class="mt-1 block text-sm font-semibold">{{ $k->namaDanBidang()[1] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </x-form.field>
                            <x-form.field name="form.pilihan_komisi_2_id" label="Pilihan komisi kedua">
                                <x-form.select name="form.pilihan_komisi_2_id" wire:model.blur="form.pilihan_komisi_2_id" :options="$this->komisi->pluck('nama', 'id')" placeholder="Tidak ada" />
                            </x-form.field>
                            <x-form.field name="form.motivasi" label="Kenapa kamu ingin bergabung?" :wajib="true" hint="Ceritakan isu kampus yang ingin kamu kawal dan apa yang bisa kamu kontribusikan.">
                                <x-form.textarea name="form.motivasi" wire:model.blur="form.motivasi" :maks="1500" rows="6" />
                            </x-form.field>
                            <x-form.field name="form.pengalaman" label="Pengalaman organisasi">
                                <x-form.textarea name="form.pengalaman" wire:model.blur="form.pengalaman" :maks="1500" rows="4" />
                            </x-form.field>
                        </div>

                        <div @class(['grid gap-5', 'hidden' => $langkah !== 3])>
                            <x-form.field name="form.cv" label="CV (PDF, maks. 2 MB)">
                                <input type="file" accept="application/pdf" wire:model="form.cv" class="block w-full rounded-2xl border border-dashed border-line-strong bg-bg p-4 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-primary file:px-4 file:py-2 file:font-semibold file:text-on-primary">
                                <span wire:loading wire:target="form.cv" class="text-sm text-ink-muted">Mengunggah…</span>
                            </x-form.field>
                            <x-form.field name="form.setuju">
                                <label class="flex cursor-pointer items-start gap-3 text-[0.95rem]">
                                    <input type="checkbox" wire:model="form.setuju" class="mt-1 size-5 shrink-0 accent-(--primary)">
                                    <span>Data yang saya isi benar, dan saya bersedia mengikuti seluruh tahapan seleksi.</span>
                                </label>
                            </x-form.field>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-line pt-6">
                            @if ($langkah > 1)<x-button variant="ghost" wire:click="kembali"><x-ikon name="panah-kiri" /> Kembali</x-button>@else<span class="text-sm text-ink-muted">Langkah {{ $langkah }} dari 3</span>@endif
                            <x-button type="submit" :variant="$langkah < 3 ? 'primary' : 'accent'" wire:loading.attr="disabled" wire:target="lanjut,daftar,form.cv">
                                {{ $langkah < 3 ? 'Lanjut' : 'Kirim pendaftaran' }} <x-ikon :name="$langkah < 3 ? 'panah-kanan' : 'kirim'" />
                            </x-button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </section>
</div>
