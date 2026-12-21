# CLAUDE.md — Website Resmi SEMA [NAMA UIN]

File ini dibaca otomatis oleh Claude Code di setiap sesi. Isinya aturan tetap proyek.
Ganti semua teks dalam [KURUNG SIKU] sebelum mulai.

## Identitas proyek
- Website resmi SEMA (Senat Mahasiswa) [NAMA UIN]. Berdiri sendiri, tidak digabung dengan BEM.
- SEMA = lembaga legislatif mahasiswa: menyerap aspirasi, membuat regulasi, mengawasi eksekutif (BEM), penyeimbang.
- Karakter: kredibel, transparan, terpercaya, segar, tidak kaku. Fokus: keterbukaan informasi, produk hukum, suara mahasiswa.
- Pengguna: mahasiswa (Gen Z, mayoritas HP), pengurus ormawa, dosen/pimpinan, auditor.
- Bahasa UI: Indonesia, tegas, jelas, sopan sesuai nilai kampus Islam.
- Warna identitas (disetujui Tahap 1, referensi lengkap: `docs/design-preview.html`):
  - Utama "Hijau Senat": terang `#0F5132` (hover `#0B3D26`, soft `#E4EFE8`), gelap `#6FCF97` (hover `#8EDBAE`, soft `#12291C`)
  - Aksen "Emas Palu": `#C9A227` (gelap `#E5C35A`), soft `#FBF3D9` / `#2E2410`. Emas TIDAK untuk teks di latar terang (2,42:1); untuk teks emas pakai `#80620C`
  - Netral terang: bg `#F7F5EF`, surface `#FFFFFF`, surface-2 `#EFECE3`, line `#DDD8CB`, line-strong `#8C887C`, ink `#1A1F1C`, ink-muted `#545D57`
  - Netral gelap: bg `#0D1210`, surface `#141B17`, surface-2 `#1B241F`, line `#26312B`, line-strong `#6B7A71`, ink `#E7ECE9`, ink-muted `#A2ADA6`
  - Font (Bunny Fonts): Fraunces (heading), Plus Jakarta Sans (body), JetBrains Mono (nomor dokumen & kode tiket)
- Tingkat SEMA: [Universitas saja / Universitas + Fakultas]
- Komisi: [contoh: Komisi A (Hukum & Regulasi), Komisi B (Pengawasan), Komisi C (Aspirasi & Advokasi)]
- Hosting target: [shared hosting cPanel / VPS]

## Tech stack (wajib)
- Laravel 12, PHP 8.3+, MySQL
- Livewire 3 + Alpine.js (bawaan Livewire), Vite
- Tailwind CSS 4, CSS-first via `@theme` di `resources/css/app.css`. JANGAN buat `tailwind.config.js`.
- Admin: Filament 4 (memakai Tailwind 4, jadi tidak bentrok dengan frontend). Jangan pakai Filament 3.
- spatie/laravel-activitylog, Pest (tanpa paket role/permission: hanya satu admin)
- Animasi: CSS native + Alpine + IntersectionObserver. GSAP hanya jika benar-benar perlu, dan jelaskan alasannya dulu.

## Gaya desain
- Modern, bersih, berwibawa, lebih tenang dari BEM. Bukan template pemerintahan, bukan ramai.
- Heading tegas dan ekspresif; body sangat mudah dibaca (banyak dokumen dan teks panjang).
- Palet: 1 warna utama + 1 aksen + netral, dengan dark mode. Tanpa gradient ungu generik, tanpa glow berlebihan.
- Layout: bento grid, kartu sudut membulat, whitespace lega, mobile-first, tabel/daftar dokumen responsif.
- Animasi boleh: fade/slide-up saat scroll (300–600ms), hover kartu/tombol, `wire:navigate`, skeleton/`wire:loading`, counter angka, timeline status aspirasi.
- Animasi dilarang: parallax berat, partikel, animasi loop tanpa henti, teks berjalan, elemen melayang.
- Wajib: `prefers-reduced-motion`, kontras WCAG AA, fokus keyboard terlihat, alt text.

## Arsitektur & konvensi kode
- Satu Livewire component per fitur. Blade component reusable: button, card, section, badge, timeline, data-table.
- Logika bisnis di `app/Actions` atau `app/Services`, bukan di component/controller.
- Validasi form Livewire memakai Form Object (`app/Livewire/Forms`).
- Setiap model: migration + factory + seeder dengan data dummy realistis (nama, judul regulasi, aspirasi bernuansa kampus).
- Eager loading untuk menghindari N+1. Index DB di kolom yang sering difilter (regulasi: jenis, tahun, status, slug; aspirasi: kode_tiket, status, komisi_id).
- Upload PDF: validasi mime + ukuran, disk terpisah, nama file acak/aman. Gambar dikonversi ke WebP.
- SEO: meta dinamis, Open Graph, sitemap, slug ramah URL.
- Performa: lazy loading, `wire:lazy`, cache query. Target Lighthouse > 90.

## Keamanan (tidak boleh dilanggar)
- CSRF aktif, rate limiting di form publik, honeypot di form aspirasi.
- Anonimitas pengirim aspirasi dijaga: JANGAN simpan IP mentah. Simpan hash (HMAC dengan app key) bila perlu untuk throttle.
- Aspirasi anonim tidak boleh menyimpan nama/email/NIM.
- Panel admin hanya untuk SATU akun admin dengan akses penuh (`User::canAccessPanel` = akun aktif). Membuat user kedua dilempar `LogicException`.
- Catatan internal aspirasi tidak pernah tampil di halaman publik.

## Admin
Satu akun admin saja (keputusan 21 Des 2026, menggantikan rencana 5 role). Dibuat/diubah lewat `php artisan sema:admin`;
ganti nama, email, dan kata sandi juga bisa dari menu profil panel (`/admin/profile`). Tidak ada menu kelola pengguna.
Audit log (activitylog) untuk perubahan regulasi dan status aspirasi.

## Cara kerja dengan Claude
- Kerjakan bertahap sesuai `docs/ROADMAP.md`. Selesaikan satu tahap, lalu BERHENTI dan tunggu konfirmasi.
- Untuk tahap yang mengubah banyak file, buat rencana dulu sebelum menulis kode.
- Setelah menulis kode: jalankan `php artisan test` dan `npm run build`; perbaiki sampai lolos.
- Tulis penjelasan singkat untuk keputusan penting di akhir tiap tahap.
- Jangan menjalankan perintah yang menghapus database produksi atau file di luar folder proyek.

## Perintah penting
- Dev server: `composer run dev` → Laravel di http://localhost:8010, Vite di port 5183
  (port 8000/5173 dipakai proyek BEM; Vite memakai `strictPort`, jadi gagal jelas bila bentrok)
- Test: `php artisan test` (Pest, SQLite in-memory — tidak menyentuh DB MySQL lokal)
- Build aset: `npm run build`
- Reset data dummy: `php artisan migrate:fresh --seed` (hanya di lokal)
- Panel admin: http://localhost:8010/admin — akun lokal dari `.env` (`ADMIN_EMAIL` / `ADMIN_PASSWORD`)

## Revisi gaya "Gen Z" (permintaan 20 Des 2026, referensi video BEM UNS)
Menggantikan sebagian aturan gaya di atas atas permintaan pemilik proyek:
- Mode gelap ("Malam Senat") jadi bawaan; mode terang tetap ada lewat tombol.
- Judul: grotesk tebal `Inter Tight` + huruf serif miring `Fraunces` (helper `App\Support\Gaya::judul`, penanda `*kata*`).
- Boleh: splash loading sekali per sesi (`x-splash`), marquee footer (berhenti saat hover), piksel dekoratif (`x-piksel`),
  kilau tombol (`.kilau`), kartu menyala mengikuti kursor (`.kartu-hidup`), panel akordeon (`.akordeon`), grain.
- Pengurus punya "panggung": `/pengurus/{slug}` (Livewire `Pengurus\Tampil`), potret besar `<x-potret>` (foto hitam-putih → berwarna saat hover; tanpa foto = poster inisial + siluet). Kolom panggung di `anggota`: `kutipan`, `fokus`, `fakta_unik`, `tiktok`, `linkedin`.
- Tetap wajib: semua animasi mati di `prefers-reduced-motion`, kontras AA, fokus keyboard terlihat.

## Catatan implementasi (Tahap 4b–7)
- Ikon: `<x-ikon name="..."/>` (daftar di `resources/views/components/ikon.blade.php`). Jangan buat `x-icon`: bentrok dengan blade-icons milik Filament.
- Closure Filament diinjeksi berdasarkan **nama** parameter: tulis `fn (Builder $query) => ...`, `fn ($record)`, `fn ($state)`. `fn ($q)` akan menerima null.
- HTML dari RichEditor selalu dirender lewat `App\Support\Html::bersihkan()` (allowlist DOMDocument).
- Livewire me-morph atribut class; `x-reveal` dipulihkan oleh hook di `resources/js/animations/reveal.js`.
- Semua rate limit form memakai kunci `AnonymityHasher` (HMAC IP) di cache; tidak ada IP di database.
- Slug otomatis (`Models\Concerns\SlugOtomatis`), konversi WebP gambar admin (`Observers\KonversiGambarWebp`), dan pembersihan cache publik (`Observers\BersihkanCachePublik`) berjalan lewat model.
- Satu-satunya policy: `ActivityPolicy` (audit log hanya bisa dibaca). Resource lain tanpa policy = admin boleh semua.

## Catatan lingkungan lokal
- Windows + XAMPP: PHP 8.4, MariaDB 10.4 (`D:\xampp\mysql\bin\mysql.exe`, user root tanpa password), DB `sema_uin`.
- Jalankan `composer require` dengan constraint `^` lewat Bash, bukan PowerShell: `composer.bat` lewat cmd membuang `^`
  sehingga `^4.0` terbaca sebagai versi pas `4.0.0`.
- Session memakai driver `file`, bukan `database` (tabel `sessions` menyimpan IP mentah — melanggar aturan anonimitas).
- Livewire + Alpine di-bundle lewat `resources/js/app.js` (ESM) dengan `@livewireScriptConfig`. Daftarkan
  `Alpine.data`/direktif di sana, jangan import Alpine terpisah.
