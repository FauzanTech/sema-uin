/**
 * Animasi 1 — fade & slide-up saat elemen masuk layar (Tahap 1).
 *
 * Pemakaian:  <div x-data x-reveal>…</div>
 *             <div x-data x-reveal="120">…</div>   (jeda 120 ms)
 *
 * Berjalan sekali (observer diputus setelah terlihat). Gaya ada di
 * app.css (.reveal / .is-visible), termasuk fallback prefers-reduced-motion.
 */
export function registerReveal(Alpine) {
    Alpine.directive('reveal', (el, { expression }, { cleanup }) => {
        el.classList.add('reveal');

        if (expression) {
            el.style.setProperty('--delay', `${parseInt(expression, 10) || 0}ms`);
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            el.classList.add('is-visible');
            return;
        }

        const observer = new IntersectionObserver(
            ([entry]) => {
                if (!entry.isIntersecting) return;
                el.classList.add('is-visible');
                observer.disconnect();
            },
            { threshold: 0.15, rootMargin: '0px 0px -40px 0px' },
        );

        observer.observe(el);
        cleanup(() => observer.disconnect());
    });
}
