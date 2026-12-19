/**
 * Animasi 2 — counter angka statistik (Tahap 1).
 *
 * Pemakaian:
 *   <span x-data="counter(1284)" x-intersect.once="start()" x-text="display">1.284</span>
 *
 * Angka akhir sudah tertulis di HTML (untuk SEO & pembaca layar);
 * animasi hanya berjalan bila pengguna tidak memilih reduced motion.
 */
export function registerCounter(Alpine) {
    const fmt = new Intl.NumberFormat('id-ID');

    Alpine.data('counter', (target = 0, duration = 1200) => ({
        display: fmt.format(target),

        start() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            const t0 = performance.now();
            const tick = (now) => {
                const p = Math.min((now - t0) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3); // easeOutCubic
                this.display = fmt.format(Math.round(target * eased));
                if (p < 1) requestAnimationFrame(tick);
            };

            requestAnimationFrame(tick);
        },
    }));
}
