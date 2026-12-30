<div>
    <x-page-header
        bab="Program Kami"
        judul="Suaramu, dua *jalur*"
        deskripsi="Punya masalah yang perlu diselesaikan? Kirim aspirasi. Punya gagasan yang ingin dibaca orang? Kirim opini."
        :breadcrumb="[['label' => 'Program']]" />

    <section class="py-[clamp(2.5rem,6vw,4.5rem)]">
        <div class="mx-auto w-[min(1180px,100%-2.5rem)]">
            <div class="grid gap-5 lg:grid-cols-2">
                <x-kartu-program judul="Aspirasi" gambar="ilustrasi-aspirasi.webp" :utama="['Kirim Aspirasi', '/aspirasi']" :kedua="['Bank Aspirasi', '/aspirasi/ditindaklanjuti']">
                    Tempat menyampaikan saran, kritik, dan ide untuk kemajuan bersama. Boleh anonim, dan prosesnya bisa kamu lacak.
                </x-kartu-program>
                <x-kartu-program judul="Opini" gambar="ilustrasi-opini.webp" :gelap="true" :utama="['Kirim Opini', '/opini/kirim']" :kedua="['Rubrik Opini', '/opini']">
                    Ruang untuk pandangan kritismu tentang isu hukum, sosial, keagamaan, dan kehidupan kampus. Terbit atas namamu.
                </x-kartu-program>
            </div>

            <div class="mt-5 grid gap-px overflow-hidden rounded-card border border-line bg-line sm:grid-cols-3">
                <a href="{{ url('/aspirasi/ditindaklanjuti') }}" wire:navigate class="bg-surface p-6 text-ink no-underline hover:bg-surface-2"><span class="block font-display text-4xl font-extrabold tabular-nums">{{ $jumlahAspirasi }}</span><span class="mt-1 block text-ink-muted">aspirasi sudah ditanggapi terbuka</span></a>
                <a href="{{ url('/opini') }}" wire:navigate class="bg-surface p-6 text-ink no-underline hover:bg-surface-2"><span class="block font-display text-4xl font-extrabold tabular-nums">{{ $jumlahOpini }}</span><span class="mt-1 block text-ink-muted">opini mahasiswa terbit</span></a>
                <a href="{{ url('/aspirasi/lacak') }}" wire:navigate class="flex items-center gap-4 bg-surface p-6 text-ink no-underline hover:bg-surface-2"><x-ikon name="tiket" class="size-8 text-primary" /><span><span class="block font-bold">Sudah punya kode tiket?</span><span class="text-ink-muted">Lacak aspirasimu</span></span></a>
            </div>
        </div>
    </section>
</div>
