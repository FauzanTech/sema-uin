# CLAUDE.md — Website Resmi SEMA-FSH UIN Alauddin Makassar

File ini dibaca otomatis oleh Claude Code di setiap sesi. Isinya aturan tetap proyek.

## Identitas proyek
- Website resmi Senat Mahasiswa Fakultas Syariah dan Hukum (SEMA-FSH) UIN Alauddin Makassar, pengganti situs WordPress
  https://semafsh-uinam.com/ (izin memakai semua datanya sudah ada). Berdiri sendiri, tidak digabung dengan BEM.
- SEMA = lembaga legislatif mahasiswa: menyerap aspirasi, membuat regulasi, mengawasi eksekutif (BEM), penyeimbang.
- Karakter: kredibel, transparan, terpercaya, segar, tidak kaku. Fokus: keterbukaan informasi, produk hukum, suara mahasiswa.
- Pengguna: mahasiswa (Gen Z, mayoritas HP), pengurus ormawa, dosen/pimpinan, auditor.
- Bahasa UI: Indonesia, tegas, jelas, sopan sesuai nilai kampus Islam.
- Warna identitas (Tahap 8, diturunkan dari nila situs lama; token di `resources/css/app.css`):
  - Utama "Nila Senat": terang `#454F96` (soft `#E3E7FB`), gelap `#A9B7F5` (soft `#2C3359`)
  - Panel pekat `--panel` (`bg-panel`): `#2F3763` / `#343C74`. Teks putih & kuning HANYA di atas `bg-panel`, jangan di `bg-primary` (di mode gelap 1,24:1)
  - Aksen kuning: `#F2BE3A` / `#F6C94A`. Bukan untuk teks di latar terang; pakai `text-accent-ink` (`#7A5A05`)
  - Netral terang: bg `#F4F5FC`, surface `#FFFFFF`, surface-2 `#E7EAF8`, ink `#1B1F35`, ink-muted `#525A7C`
  - Netral gelap: bg `#171A2C`, surface `#20243B`, surface-2 `#2B304D`, ink `#F0F2FF`, ink-muted `#B1B9DC`
  - Font (Bunny Fonts): Inter Tight (judul), Fraunces (aksen miring), Plus Jakarta Sans (body), JetBrains Mono (nomor dokumen & kode tiket)
- Tingkat SEMA: fakultas. Tabel/model `fakultas` berisi **program studi** (label UI "Program studi").
- Komisi: Disiplin, Penyaluran Aspirasi, Penetapan Kebijakan, Pengawasan.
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
- Dev server: `composer run dev` → Laravel di http://localhost:8000, Vite di port bawaan (5173)
  (proyek BEM juga memakai port 8000: jalankan salah satu saja, atau `php artisan serve --port=8001` untuk yang kedua)
- Test: `php artisan test` (Pest, SQLite in-memory — tidak menyentuh DB MySQL lokal)
- Build aset: `npm run build`
- Isi ulang data asli: `php artisan migrate:fresh --seed` (hanya di lokal; menghapus suntingan admin). Data dummy: tambah `--seeder=DemoSeeder`
- Panel admin: http://localhost:8000/admin — akun lokal dari `.env` (`ADMIN_EMAIL` / `ADMIN_PASSWORD`)

## Revisi gaya "Gen Z" (permintaan 20 Des 2026, referensi video BEM UNS)
Menggantikan sebagian aturan gaya di atas atas permintaan pemilik proyek:
- Mode gelap jadi bawaan; mode terang tetap ada lewat tombol.
- Judul: grotesk tebal `Inter Tight` + huruf serif miring `Fraunces` (helper `App\Support\Gaya::judul`, penanda `*kata*`).
- Boleh: splash loading sekali per sesi (`x-splash`), marquee footer (berhenti saat hover), piksel dekoratif (`x-piksel`).
  Efek neon/cahaya DIHAPUS (30 Des 2026): tombol & kartu memakai gaya "cetak" (`.tombol-cetak`, `.kartu-cetak`:
  garis tegas + bayangan offset solid; kartu bergerak pegas & saling memberi ruang lewat `resources/js/animations/kartu.js`), latar memakai garis kisi (`.kisi`). Jangan pakai bayangan berwarna yang diblur atau gradien cahaya.
- Hero beranda memakai warna latar gelap yang sama dengan halaman lain (`#171A2C`). Jangan pasang lapisan (grain, kabut putih) yang memucatkan warna.
- Footer ringkas: tanpa watermark raksasa, pita teks berjalan tipis.
- Fitur "panggung" pengurus sudah DIHAPUS (30 Des 2026, permintaan pemilik). Pengurus tampil sebagai kartu biasa (`<x-kartu-pengurus>`): foto, nama, jabatan.
- Tetap wajib: semua animasi mati di `prefers-reduced-motion`, kontras AA, fokus keyboard terlihat.

## Catatan implementasi (Tahap 4b–7)
- Ikon: `<x-ikon name="..."/>` (daftar di `resources/views/components/ikon.blade.php`). Jangan buat `x-icon`: bentrok dengan blade-icons milik Filament.
- Closure Filament diinjeksi berdasarkan **nama** parameter: tulis `fn (Builder $query) => ...`, `fn ($record)`, `fn ($state)`. `fn ($q)` akan menerima null.
- HTML dari RichEditor selalu dirender lewat `App\Support\Html::bersihkan()` (allowlist DOMDocument).
- Livewire me-morph atribut class; `x-reveal` dipulihkan oleh hook di `resources/js/animations/reveal.js`.
- Semua rate limit form memakai kunci `AnonymityHasher` (HMAC IP) di cache; tidak ada IP di database.
- Slug otomatis (`Models\Concerns\SlugOtomatis`), konversi WebP gambar admin (`Observers\KonversiGambarWebp`), dan pembersihan cache publik (`Observers\BersihkanCachePublik`) berjalan lewat model.
- Satu-satunya policy: `ActivityPolicy` (audit log hanya bisa dibaca). Resource lain tanpa policy = admin boleh semua.

## Fitur dari situs lama (Tahap 8)
- Rubrik Opini (`/opini`), Kirim Opini (`/opini/kirim`), Program (`/program`), Law & Track (`/regulasi`), Bank Aspirasi (`/aspirasi/ditindaklanjuti`).
- Kiriman opini selalu `menunggu` sampai diterbitkan admin. `kontak_penulis` dan `naskah_path` tidak pernah tampil publik.
- Data asli: snapshot di `database/data/situs-lama`, diimpor dengan `php artisan sema:impor` (`--hanya=`, `--tanpa-berkas`). Aman diulang:
  tidak menimpa data yang ada, hanya melengkapi. Nama pengirim aspirasi sengaja tidak dibawa.
- URL WordPress lama dialihkan 301 (`TautanLamaController`); route `/{slug}` untuk berita lama harus tetap paling akhir di `routes/web.php`.
- `DatabaseSeeder` = data asli. `DemoSeeder` = data dummy, dipakai test; jangan dicampur dengan data asli.

## Catatan lingkungan lokal
- Windows + XAMPP: PHP 8.4, MariaDB 10.4 (`D:\xampp\mysql\bin\mysql.exe`, user root tanpa password), DB `sema_fsh` (DB lama `sema_uin` berisi data dummy,
  tidak dipakai lagi).
- Jalankan `composer require` dengan constraint `^` lewat Bash, bukan PowerShell: `composer.bat` lewat cmd membuang `^`
  sehingga `^4.0` terbaca sebagai versi pas `4.0.0`.
- Session memakai driver `file`, bukan `database` (tabel `sessions` menyimpan IP mentah — melanggar aturan anonimitas).
- Livewire + Alpine di-bundle lewat `resources/js/app.js` (ESM) dengan `@livewireScriptConfig`. Daftarkan
  `Alpine.data`/direktif di sana, jangan import Alpine terpisah.
