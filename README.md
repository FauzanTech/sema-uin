# Website Resmi SEMA UIN

Website Senat Mahasiswa: kotak aspirasi anonim dengan pelacakan tiket, arsip produk hukum,
kalender sidang & notulensi, pengawasan program kerja eksekutif, berita, rekrutmen, dan
satu panel admin.

**Stack:** Laravel 12 · Livewire 3 · Tailwind CSS 4 (`@theme`, tanpa `tailwind.config.js`) ·
Alpine.js · Filament 4 · spatie/laravel-activitylog · Pest · MySQL

## Fitur

| Publik | Admin (`/admin`) |
|---|---|
| Beranda (statistik lazy, aspirasi & regulasi terbaru, agenda) | Dasbor statistik + aspirasi terbaru |
| Kotak Aspirasi 3 langkah (anonim, lampiran, honeypot, rate limit) | Aspirasi: ubah status, catatan internal vs balasan publik, publikasi, pindah komisi |
| Lacak tiket dengan timeline status | Regulasi + versi PDF (SHA-256) + relasi mengubah/mencabut |
| Aspirasi yang Ditindaklanjuti (filter, detail publik) | Sidang + notulensi, Laporan kinerja/LPJ, Pengawasan proker |
| Arsip regulasi: pencarian, filter jenis/tahun/status, pratinjau & unduh PDF | Berita, Galeri, Halaman (Tentang: visi-misi, fungsi, filosofi logo) |
| Sidang: kalender bulanan, daftar mendatang/arsip, notulensi | Anggota & riwayat jabatan, Komisi, Periode, Fakultas |
| Tentang, Struktur (bagan + per komisi), profil Komisi | Rekrutmen + pendaftar (seleksi massal, unduh CV) |
| Pengawasan (donat status, progres per bidang, dokumen LPJ) | Pesan kontak, Profil admin (ganti sandi), Audit log (read-only) |
| Berita (pencarian live), Galeri (lightbox), Rekrutmen multi-step, Kontak | |
| SEO: meta, Open Graph, JSON-LD, sitemap.xml, robots.txt | |

## Menjalankan di lokal

```bash
composer install
npm install
cp .env.example .env        # isi DB_*, ADMIN_PASSWORD, SEMA_*
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
composer run dev            # http://localhost:8010
```

Hanya ada **satu akun admin**. Di lokal dibuat oleh seeder dari `ADMIN_EMAIL` / `ADMIN_PASSWORD` di `.env`.
Untuk membuat atau mengganti email/kata sandi admin (lokal maupun produksi): `php artisan sema:admin`.

## Test

```bash
php artisan test
```

134 test mencakup: alur kotak aspirasi (validasi per langkah, anonimitas, honeypot, rate limit, lampiran WebP),
lacak tiket (normalisasi, brute-force limit, catatan internal tidak bocor), halaman publik tanpa N+1,
pencarian & filter regulasi, unduhan PDF, panel admin satu akun (akun nonaktif ditolak, akun kedua ditolak),
audit log, sanitasi HTML, rekrutmen, kontak.

## Dokumen

- `CLAUDE.md` — aturan proyek
- `docs/ROADMAP.md` — tahapan & status
- `docs/erd.md`, `docs/routes-components.md` — desain data, route, komponen
- `docs/DEPLOY.md` — panduan deploy (cPanel & VPS)
