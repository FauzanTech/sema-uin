<div>
    <x-page-header bab="Kontak" judul="Ada pertanyaan? Kami mendengarkan."
        deskripsi="Kirim pertanyaan, saran, atau permintaan informasi publik. Untuk keluhan tentang kampus, gunakan Kotak Aspirasi agar bisa dilacak."
        :breadcrumb="[['label' => 'Kontak']]" />

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-8 lg:grid-cols-[20rem_minmax(0,1fr)] lg:items-start">
            <aside class="grid min-w-0 grid-cols-[minmax(0,1fr)] gap-4">
                @foreach (array_filter([['lokasi', 'Sekretariat', $kontak['alamat'], $kontak['maps_url']], ['jam', 'Jam layanan', $kontak['jam_layanan'], null], ['surat', 'Email', $kontak['email'], 'mailto:'.$kontak['email']], ['whatsapp', 'WhatsApp', '+'.$kontak['whatsapp'], 'https://wa.me/'.$kontak['whatsapp']], ['whatsapp', 'Saluran WhatsApp', $kontak['saluran_whatsapp'] ? 'Ikuti kabar SEMA-FSH' : null, $kontak['saluran_whatsapp']]], fn ($x) => filled($x[2])) as [$ikon, $label, $nilai, $tautan])
                    <div x-data x-reveal="{{ $loop->index * 60 }}" class="flex gap-4 rounded-card border border-line bg-surface p-5">
                        <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-primary-soft text-primary"><x-ikon :name="$ikon" /></span>
                        <div class="min-w-0">
                            <p class="text-sm text-ink-muted">{{ $label }}</p>
                            @if ($tautan)<a href="{{ $tautan }}" @if (str_starts_with($tautan, 'http')) target="_blank" rel="noopener" @endif class="font-semibold [overflow-wrap:anywhere] text-ink hover:text-primary">{{ $nilai }}</a>@else<p class="font-semibold">{{ $nilai }}</p>@endif
                        </div>
                    </div>
                @endforeach
                <a href="{{ url('/aspirasi') }}" wire:navigate class="group rounded-card bg-panel p-5 text-white no-underline">
                    <x-ikon name="megafon" class="size-6 text-accent" />
                    <p class="mt-3 font-semibold">Mau menyampaikan keluhan?</p>
                    <p class="mt-1 text-sm opacity-90">Gunakan Kotak Aspirasi: anonim dan bisa dilacak.</p>
                    <span class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-accent">Kirim aspirasi <x-ikon name="panah-kanan" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                </a>
            </aside>

            <div class="rounded-card border border-line bg-surface p-6 shadow-card sm:p-8">
                @if ($terkirim)
                    <div class="py-10 text-center" x-data x-reveal>
                        <div class="mx-auto grid size-16 place-items-center rounded-full bg-ok-soft text-ok"><x-ikon name="centang" class="size-8" /></div>
                        <h2 class="mt-6 text-3xl">Pesan terkirim</h2>
                        <p class="mt-2 text-ink-muted">Terima kasih. Admin SEMA akan membalas ke email yang kamu cantumkan.</p>
                        <x-button variant="secondary" class="mt-6" wire:click="$set('terkirim', false)">Kirim pesan lain</x-button>
                    </div>
                @else
                    <form wire:submit="kirim" class="relative grid gap-5 sm:grid-cols-2" novalidate>
                        <x-form.honeypot model="situs_web" />
                        @error('form')<div role="alert" class="rounded-2xl bg-bad-soft p-4 text-sm font-medium text-bad sm:col-span-2">{{ $message }}</div>@enderror
                        <x-form.field name="form.nama" label="Nama" :wajib="true"><x-form.input name="form.nama" wire:model.blur="form.nama" autocomplete="name" /></x-form.field>
                        <x-form.field name="form.email" label="Email" :wajib="true"><x-form.input name="form.email" type="email" wire:model.blur="form.email" autocomplete="email" /></x-form.field>
                        <x-form.field name="form.subjek" label="Subjek" :wajib="true" class="sm:col-span-2"><x-form.input name="form.subjek" wire:model.blur="form.subjek" /></x-form.field>
                        <x-form.field name="form.pesan" label="Pesan" :wajib="true" class="sm:col-span-2"><x-form.textarea name="form.pesan" wire:model.blur="form.pesan" :maks="3000" rows="6" /></x-form.field>
                        <div class="sm:col-span-2">
                            <x-button type="submit" wire:loading.attr="disabled" wire:target="kirim"><x-ikon name="kirim" /> Kirim pesan</x-button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
</div>
