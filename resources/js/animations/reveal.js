/**
 * Animasi 1 — fade & slide-up saat elemen masuk layar (Tahap 1).
 *
 * Pemakaian:  <div x-data x-reveal>…</div>
 *             <div x-data x-reveal="120">…</div>   (jeda 120 ms)
 *
 * Berjalan sekali (observer diputus setelah terlihat). Gaya ada di
 * app.css (.reveal / .is-visible), termasuk fallback prefers-reduced-motion.
 */
/** Elemen yang sudah pernah tampil (identitas node dipertahankan oleh morph Livewire). */
const terlihat = new WeakSet();

/**
 * Livewire me-morph atribut class dari HTML server setelah setiap request, sehingga
 * class .is-visible ikut terhapus dan elemen kembali transparan. Hook ini
 * memasangnya lagi untuk elemen yang sudah pernah tampil.
 */
export function registerRevealMorphFix(Livewire) {
    Livewire.hook('morph.updated', ({ el }) => {
        if (terlihat.has(el)) el.classList.add('reveal', 'is-visible');
    });
}

export function registerReveal(Alpine) {
    Alpine.directive('reveal', (el, { expression }, { cleanup }) => {
        el.classList.add('reveal');

        if (expression) {
            el.style.setProperty('--delay', `${parseInt(expression, 10) || 0}ms`);
        }

        if (terlihat.has(el) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            el.classList.add('is-visible');
            terlihat.add(el);
            return;
        }

        const observer = new IntersectionObserver(
            ([entry]) => {
                if (!entry.isIntersecting) return;
                el.classList.add('is-visible');
                terlihat.add(el);
                observer.disconnect();
            },
            { threshold: 0.15, rootMargin: '0px 0px -40px 0px' },
        );

        observer.observe(el);
        cleanup(() => observer.disconnect());
    });
}
