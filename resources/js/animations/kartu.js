/**
 * Animasi kartu (.kartu-cetak): saat kursor berada di atas satu kartu,
 * kartu itu condong mengikuti kursor dan kartu tetangganya bergeser memberi
 * ruang. Semua nilai digerakkan pegas, jadi pindah antarkartu terasa menyambung.
 *
 * JS hanya menulis variabel CSS (--gx, --gy, --dx, --dy, --putar); tampilannya di
 * app.css. Satu pendengar di document, aman untuk wire:navigate & morph Livewire.
 * Mati di layar sentuh dan saat prefers-reduced-motion.
 */
const KEKAKUAN = 210;
const REDAMAN = 19;
const DORONG = 7; // px, jarak geser tetangga terdekat
const JANGKAUAN = 620; // px, di luar ini tetangga tidak bergerak

const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)');
const keadaan = new Map(); // kartu -> { gx, gy, dx, dy } masing-masing [nilai, laju, target]
let aktif = null;
let bingkai = 0;
let terakhir = 0;

const ambil = (el) => {
    if (!keadaan.has(el)) keadaan.set(el, { gx: [0, 0, 0], gy: [0, 0, 0], dx: [0, 0, 0], dy: [0, 0, 0] });
    return keadaan.get(el);
};

function langkah(kini) {
    const dt = Math.min((kini - terakhir) / 1000, 1 / 30);
    terakhir = kini;

    for (const [el, s] of keadaan) {
        let diam = true;
        for (const p of Object.values(s)) {
            p[1] += (KEKAKUAN * (p[2] - p[0]) - REDAMAN * p[1]) * dt;
            p[0] += p[1] * dt;
            if (Math.abs(p[2] - p[0]) > 0.004 || Math.abs(p[1]) > 0.02) diam = false;
        }

        const pulang = Object.values(s).every((p) => p[2] === 0);
        if (!el.isConnected || (diam && pulang)) {
            ['--gx', '--gy', '--dx', '--dy', '--putar'].forEach((n) => el.style.removeProperty(n));
            keadaan.delete(el);
            continue;
        }

        el.style.setProperty('--gx', s.gx[0].toFixed(3));
        el.style.setProperty('--gy', s.gy[0].toFixed(3));
        el.style.setProperty('--dx', `${s.dx[0].toFixed(2)}px`);
        el.style.setProperty('--dy', `${s.dy[0].toFixed(2)}px`);
    }

    bingkai = keadaan.size ? requestAnimationFrame(langkah) : 0;
}

function jalankan() {
    if (bingkai) return;
    terakhir = performance.now();
    bingkai = requestAnimationFrame(langkah);
}

/** Kartu lain dalam grid yang sama (kartu bisa dibungkus <li>). */
function tetangga(kartu) {
    let wadah = kartu.parentElement;
    if (wadah && wadah.querySelectorAll('.kartu-cetak').length < 2) wadah = wadah.parentElement;
    return wadah ? [...wadah.querySelectorAll('.kartu-cetak')].filter((k) => k !== kartu) : [];
}

function pindah(kartu) {
    for (const s of keadaan.values()) Object.values(s).forEach((p) => (p[2] = 0));
    aktif = kartu;

    if (kartu) {
        const r = kartu.getBoundingClientRect();
        // Kartu lebar diputar lebih sedikit supaya ujungnya tidak terayun jauh.
        kartu.style.setProperty('--putar', `${(0.9 * Math.min(1, 340 / r.width)).toFixed(2)}deg`);

        for (const k of tetangga(kartu)) {
            const b = k.getBoundingClientRect();
            const x = b.left + b.width / 2 - (r.left + r.width / 2);
            const y = b.top + b.height / 2 - (r.top + r.height / 2);
            const jarak = Math.hypot(x, y);
            if (!jarak || jarak > JANGKAUAN) continue;
            const kuat = DORONG * (1 - jarak / JANGKAUAN);
            const s = ambil(k);
            s.dx[2] = (x / jarak) * kuat;
            s.dy[2] = (y / jarak) * kuat;
        }
    }
    jalankan();
}

export function registerKartu() {
    document.addEventListener(
        'pointermove',
        (e) => {
            const boleh = e.pointerType === 'mouse' && !kurangiGerak.matches;
            const kartu = (boleh && e.target.closest?.('.kartu-cetak')) || null;
            if (kartu !== aktif) pindah(kartu);
            if (!kartu) return;

            const r = kartu.getBoundingClientRect();
            const batas = (n) => Math.max(-1, Math.min(1, n));
            const s = ambil(kartu);
            s.gx[2] = batas(((e.clientX - r.left) / r.width) * 2 - 1);
            s.gy[2] = batas(((e.clientY - r.top) / r.height) * 2 - 1);
            jalankan();
        },
        { passive: true },
    );
    document.documentElement.addEventListener('pointerleave', () => aktif && pindah(null));
}
