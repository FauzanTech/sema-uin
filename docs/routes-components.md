# Route & Component — Website SEMA

Tahap 2. Pasangan dari [`erd.md`](erd.md). Slug URL berbahasa Indonesia, huruf kecil, dan dipisah tanda hubung.
Semua halaman publik memakai `wire:navigate` (navigasi tanpa reload penuh).

## 1. Route publik (`routes/web.php`)

Kolom "Handler": `LW` = Livewire full-page component, `Ctrl` = controller biasa (untuk file dan XML, yang tidak butuh reaktivitas).

| Method | URL | Nama route | Handler | Catatan |
|---|---|---|---|---|
| GET | `/` | `beranda` | LW `Beranda` | Statistik di-cache 10 menit. |
| GET | `/tentang` | `tentang` | LW `Halaman\Tampil` | Dari tabel `halaman` (slug `tentang`). |
| GET | `/struktur` | `struktur` | LW `Struktur\Index` | `?periode=2026-2027` via `#[Url]`. |
| GET | `/program` | `program` | LW `Program` | Pintu ke Aspirasi & Opini. |
| GET | `/opini` | `opini.index` | LW `Opini\Index` | `?q=&kategori=`. Hanya yang terbit. |
| GET | `/opini/kirim` | `opini.kirim` | LW `Opini\Kirim` | Honeypot, 3 kiriman/jam. Masuk sebagai `menunggu`. |
| GET | `/opini/{opini:slug}` | `opini.tampil` | LW `Opini\Tampil` | 404 bila belum terbit. |
| GET | `/admin/berkas/naskah-opini/{opini}` | `admin.naskah` | Ctrl `AdminDokumenController@naskah` | Unduh naskah opini, khusus admin. |
| GET | URL WordPress lama, `/{slug}` | — | Ctrl `TautanLamaController` | Redirect 301. `/{slug}` harus route terakhir. |
| GET | `/komisi/{komisi:slug}` | `komisi.tampil` | LW `Komisi\Tampil` | Anggota, tugas, dan jumlah aspirasi yang ditangani. |
| GET | `/aspirasi` | `aspirasi.kirim` | LW `Aspirasi\Kirim` | Form. Throttle `aspirasi`. |
| GET | `/aspirasi/lacak` | `aspirasi.lacak` | LW `Aspirasi\Lacak` | Kode tiket **tidak** masuk URL. Throttle `lacak`. |
| GET | `/aspirasi/ditindaklanjuti` | `aspirasi.publik` | LW `Aspirasi\Ditindaklanjuti` | Filter kategori/fakultas/status. |
| GET | `/aspirasi/ditindaklanjuti/{aspirasi:public_id}` | `aspirasi.publik.tampil` | LW `Aspirasi\TampilPublik` | Hanya `is_publik = true`. Selain itu 404. |
| GET | `/regulasi` | `regulasi.index` | LW `Regulasi\Arsip` | `?q=&jenis=&tahun=&status=` via `#[Url]`, jadi hasil filter bisa dibagikan. |
| GET | `/regulasi/{regulasi:slug}` | `regulasi.tampil` | LW `Regulasi\Tampil` | Pratinjau PDF, riwayat versi, relasi "mencabut/dicabut oleh". |
| GET | `/regulasi/{regulasi:slug}/pratinjau/{versi?}` | `regulasi.pratinjau` | Ctrl `DokumenController@pratinjau` | `Content-Disposition: inline`, dipakai di `<iframe>`. |
| GET | `/regulasi/{regulasi:slug}/unduh/{versi?}` | `regulasi.unduh` | Ctrl `DokumenController@unduh` | Stream dari disk privat, menambah `jumlah_unduh`. Throttle `unduh`. |
| GET | `/sidang` | `sidang.index` | LW `Sidang\Index` | Tab: mendatang / arsip, filter jenis. |
| GET | `/sidang/{sidang:slug}` | `sidang.tampil` | LW `Sidang\Tampil` | Agenda, notulensi (bila sudah terbit), regulasi yang disahkan. |
| GET | `/pengawasan` | `pengawasan` | LW `Pengawasan\Index` | Progres proker BEM + daftar laporan kinerja. |
| GET | `/laporan/{laporan:slug}/unduh` | `laporan.unduh` | Ctrl `DokumenController@laporan` | |
| GET | `/berita` | `berita.index` | LW `Berita\Index` | Pencarian live (`wire:model.live.debounce.300ms`). |
| GET | `/berita/{berita:slug}` | `berita.tampil` | LW `Berita\Tampil` | |
| GET | `/rekrutmen` | `rekrutmen.index` | LW `Rekrutmen\Index` | |
| GET | `/rekrutmen/{rekrutmen:slug}/daftar` | `rekrutmen.daftar` | LW `Rekrutmen\Daftar` | Multi-step. Ditutup otomatis di luar `buka_at`–`tutup_at`. Throttle `form`. |
| GET | `/galeri` | `galeri.index` | LW `Galeri\Index` | |
| GET | `/galeri/{galeri:slug}` | `galeri.tampil` | LW `Galeri\Tampil` | Lightbox Alpine. |
| GET | `/kontak` | `kontak` | LW `Kontak` | Throttle `form`. |
| GET | `/sitemap.xml` | `sitemap` | Ctrl `SitemapController` | Di-cache 1 jam. Tidak memuat kode tiket. |
| GET | `/robots.txt` | — | file statis | |

Form Livewire tidak membutuhkan route POST terpisah karena dikirim lewat endpoint `/livewire/update` (CSRF aktif). Throttle dipasang di dalam action memakai `RateLimiter`, bukan sebagai middleware route. Middleware `throttle` di route GET hanya membatasi berapa kali halaman dibuka, bukan berapa kali form dikirim.

### Rate limiter (didaftarkan di `AppServiceProvider`)

Kunci limiter selalu berupa HMAC IP (`AnonymityHasher`), tidak pernah IP mentah.

| Nama | Batas | Dipakai di |
|---|---|---|
| `aspirasi` | 3 kiriman / jam / perangkat | `KirimAspirasi` |
| `lacak` | 10 percobaan / menit | `Aspirasi\Lacak`, untuk mencegah brute force kode tiket |
| `form` | 5 / jam | Kontak, rekrutmen |
| `unduh` | 60 / menit | `DokumenController` |

## 2. Route admin (Filament 4, panel `/admin`)

Login di `/admin/login`. Hanya ada **satu akun admin** dengan akses penuh ke semua menu; tidak ada registrasi
dan tidak ada menu kelola pengguna. Akun dibuat/diubah dengan `php artisan sema:admin`, dan admin bisa mengganti
nama, email, serta kata sandi sendiri di `/admin/profile`.

| Grup menu | Resource |
|---|---|
| Aspirasi | `AspirasiResource` (lihat, ubah status, tanggapan internal/publik, publikasi, pindah komisi), `KategoriAspirasiResource`, `PesanKontakResource` |
| Legislasi | `RegulasiResource` (+ versi PDF, relasi), `SidangResource` (+ notulensi), `PengawasanProkerResource`, `LaporanKinerjaResource` |
| Konten | `BeritaResource`, `GaleriResource`, `HalamanResource` |
| Organisasi | `AnggotaResource` (+ jabatan & panggung), `KomisiResource`, `PeriodeResource`, `FakultasResource`, `RekrutmenResource` (+ pendaftar) |
| Sistem | `AuditLogResource` (hanya baca) |

Berkas privat (lampiran aspirasi, CV, PDF draf) disajikan `AdminDokumenController` di bawah middleware `auth`.

## 3. Livewire component

Satu component per fitur, di `app/Livewire`. Form memakai Form Object di `app/Livewire/Forms`.

| Component | Form Object | Isi / perilaku |
|---|---|---|
| `Beranda` | — | Hero, CTA. Merender component anak `Beranda\Statistik` dengan `lazy`. |
| `Beranda\Statistik` | — | Counter (aspirasi masuk/ditindaklanjuti, regulasi, sidang), dengan placeholder skeleton. |
| `Halaman\Tampil` | — | Konten statis dari tabel `halaman`. |
| `Struktur\Index` | — | Filter periode, dikelompokkan per pimpinan/komisi. Eager load `keanggotaan.anggota.fakultas`. |
| `Komisi\Tampil` | — | Profil komisi, anggota periode aktif, aspirasi publik yang ditangani. |
| `Aspirasi\Kirim` | `AspirasiForm` | Toggle anonim (field identitas disembunyikan dan dikosongkan), kategori, fakultas, judul, isi, lampiran (`WithFileUploads`), honeypot, validasi realtime. Setelah sukses: tampilan kode tiket + tombol salin. |
| `Aspirasi\Lacak` | `LacakTiketForm` | Input kode tiket, lalu menampilkan `<x-timeline>` beserta tanggapan bertipe publik saja. |
| `Aspirasi\Ditindaklanjuti` | — | Daftar aspirasi publik + filter + paginasi. |
| `Aspirasi\TampilPublik` | — | Ringkasan publik, timeline, tanggapan resmi. |
| `Regulasi\Arsip` | — | Pencarian + filter, query di-cache per kombinasi filter, `wire:loading` skeleton. |
| `Regulasi\Tampil` | — | Detail, PDF viewer, daftar versi, regulasi terkait. |
| `Sidang\Index` | — | Tab mendatang/arsip, filter jenis. |
| `Sidang\Tampil` | — | Agenda, kehadiran, notulensi, galeri terkait. |
| `Pengawasan\Index` | — | Tabel progres proker + daftar laporan. |
| `Berita\Index` | — | Pencarian live + filter kategori. |
| `Berita\Tampil` | — | Artikel + berita terkait. |
| `Rekrutmen\Index` | — | Rekrutmen yang sedang buka. |
| `Rekrutmen\Daftar` | `PendaftaranForm` | Tiga langkah (data diri → pilihan komisi & motivasi → unggah CV & konfirmasi). Validasi dilakukan per langkah. |
| `Galeri\Index`, `Galeri\Tampil` | — | Grid album, lightbox. |
| `Kontak` | `KontakForm` | Form + honeypot. |

## 4. Blade component (`resources/views/components`)

| Component | Kegunaan |
|---|---|
| `layouts/app` | Layout utama: `<head>` (SEO, font, skrip dark mode tanpa kedip), navbar, slot, footer. |
| `layouts/partials/navbar`, `mobile-drawer`, `footer` | Navigasi. Drawer memakai Alpine + `x-trap` (fokus terkunci di dalam drawer). |
| `theme-toggle` | Tombol mode terang/gelap (Alpine + `localStorage`). |
| `seo` | Meta title/description, Open Graph, canonical. Dipanggil dengan props dari tiap halaman. |
| `button` | Varian `primary`, `accent`, `secondary`, `ghost`; ukuran `sm`/`md`; bisa dirender sebagai `<a>` atau `<button>`; ada state `loading` (terhubung ke `wire:loading`). |
| `card` | Kartu dasar + opsi `hover`. |
| `section` | Pembungkus bagian halaman dengan motif "Bab" (label bab, judul, deskripsi). |
| `page-header` | Judul halaman + breadcrumb. |
| `breadcrumb` | Dengan JSON-LD `BreadcrumbList` untuk SEO. |
| `kartu-pengurus`, `kartu-komisi`, `kartu-program`, `opini-card`, `berita-card`, `bagikan` | Kartu konten dan tombol bagikan. |
| `badge` | Badge dasar (varian warna). |
| `status-badge` | Menerima enum (`StatusRegulasi`, `StatusAspirasi`, `StatusSidang`), lalu memilih label dan warna otomatis dari method `label()`/`color()` milik enum. |
| `timeline` | Timeline status aspirasi beranimasi (kode dari Tahap 1). |
| `data-table` | Tabel yang berubah menjadi kartu di layar < 720 px. Slot `head`, `row`, `empty`. |
| `stat-counter` | Angka + label dengan Alpine `counter`. |
| `skeleton` | Placeholder untuk `wire:loading` dan `lazy`. |
| `empty-state` | Tampilan "belum ada data" yang ramah. |
| `form/field`, `form/input`, `form/select`, `form/textarea`, `form/file-upload`, `form/honeypot` | Elemen form dengan label, hint, pesan error, dan `aria-describedby`. |
| `pdf-viewer` | `<iframe>` pratinjau + tombol unduh, dengan fallback tautan di HP. |
| `pagination` | View paginasi Livewire yang disesuaikan dengan desain. |
| `ikon` | Ikon SVG inline: `<x-ikon name="unduh" />`. Bukan `x-icon` karena nama itu sudah dipakai blade-icons bawaan Filament. |

## 5. Lapisan logika (rencana)

```
app/
├── Actions/
│   ├── Aspirasi/KirimAspirasi.php          # simpan, buang identitas jika anonim, rute komisi, riwayat status awal
│   ├── Aspirasi/UbahStatusAspirasi.php     # update status + riwayat_status + activitylog (dalam 1 transaksi)
│   ├── Aspirasi/TambahTanggapan.php
│   ├── Regulasi/UnggahVersiRegulasi.php    # validasi PDF, nama ULID, hash, set is_terkini
│   └── Rekrutmen/DaftarRekrutmen.php
├── Services/
│   ├── AnonymityHasher.php                 # HMAC-SHA256(ip, app.key) untuk kunci throttle
│   ├── KodeTiketGenerator.php              # ASP-YY-XXXXXX, Crockford Base32, cek unik
│   ├── StatistikService.php                # angka beranda, di-cache
│   └── ImageService.php                    # konversi WebP + hapus EXIF
├── Enums/                                  # JenisRegulasi, StatusRegulasi, StatusAspirasi, JenisSidang,
│                                           # StatusSidang, TipeTanggapan, JabatanAnggota, StatusPendaftar, ...
├── Policies/                               # satu per model yang dikelola admin
└── Livewire/Forms/                         # AspirasiForm, LacakTiketForm, PendaftaranForm, KontakForm
```
