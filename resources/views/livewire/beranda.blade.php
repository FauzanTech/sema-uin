<div>
    <section class="border-b border-line py-[clamp(3.5rem,10vw,7rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            <p x-data x-reveal
               class="flex items-center gap-3 font-display italic text-accent-ink after:h-px after:w-12 after:bg-accent">
                Senat Mahasiswa UIN
            </p>

            <h1 x-data x-reveal="60" class="mt-4 max-w-[14ch] text-[clamp(2.6rem,7vw,5rem)]">
                Suara mahasiswa, <em class="font-medium text-primary">tercatat</em> dan terbuka.
            </h1>

            <p x-data x-reveal="120" class="mt-6 max-w-[52ch] text-[clamp(1.1rem,2vw,1.3rem)] text-ink-muted">
                Sampaikan aspirasi, pantau tindak lanjutnya, dan baca seluruh produk hukum
                Senat Mahasiswa di satu tempat.
            </p>

            <div x-data x-reveal="180" class="mt-8 flex flex-wrap gap-3">
                <x-button variant="primary" :href="url('/aspirasi')">Kirim Aspirasi</x-button>
                <x-button variant="secondary" :href="url('/regulasi')">Lihat Produk Hukum</x-button>
            </div>
        </div>
    </section>
</div>
