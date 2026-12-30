# ERD — Website SEMA

Tahap 2. Rancangan basis data (MySQL 8, InnoDB, utf8mb4). Belum ada migration.
Daftar route dan component ada di [`routes-components.md`](routes-components.md).

## Perubahan Tahap 8

- Tabel baru `opini`: judul, slug (unik), penulis, keterangan_penulis, kontak_penulis (admin saja), kategori, ringkasan, isi, foto_path, naskah_path (disk privat), status (`menunggu`/`terbit`/`ditolak`), published_at, dibaca, soft delete. Tidak berelasi ke `users`: penulisnya mahasiswa, bukan akun.
- `regulasi.penerbit`: dokumen Law & Track juga berasal dari rektor, dekan, dan negara.
- SEMA-nya tingkat fakultas, jadi tabel `fakultas` dipakai untuk **program studi**. Nama tabel dibiarkan agar relasi tidak berubah.

## Asumsi awal

Bagian CLAUDE.md berikut masih berupa placeholder, jadi rancangan ini memakai asumsi:

| Placeholder | Asumsi yang dipakai | Dampak bila berbeda |
|---|---|---|
| Tingkat SEMA | **Universitas saja.** Fakultas hanya data rujukan (asal pengirim aspirasi, asal anggota). | Bila ada SEMA Fakultas: tambah kolom `fakultas_id` (nullable) di `komisi`, `keanggotaan`, `regulasi`, `sidang`, dan scope policy per fakultas. Struktur tabel lain tetap. |
| Komisi | Disimpan di tabel `komisi`, seeder memakai contoh CLAUDE.md: Komisi A (Hukum & Regulasi), B (Pengawasan), C (Aspirasi & Advokasi). | Cukup ubah seeder, tidak perlu mengubah skema. |

## Konvensi

- **Nama tabel bahasa Indonesia, tanpa akhiran "s"**: `regulasi`, `aspirasi`, `komisi`. Setiap model menulis `protected $table` secara eksplisit. Alasannya: pluralisasi bawaan Laravel menghasilkan `regulasis` dan `komisis`, yang janggal. Foreign key tetap mengikuti konvensi Laravel (`komisi_id`), jadi relasi tidak perlu konfigurasi tambahan.
- Kolom status dan jenis memakai **PHP backed enum** (`app/Enums`) yang di-cast di model. Di DB disimpan sebagai `string` (varchar), bukan tipe `ENUM` MySQL, supaya menambah nilai baru tidak butuh `ALTER TABLE`.
- Semua tabel punya `created_at` / `updated_at` (tidak ditulis ulang di diagram). Soft delete (`deleted_at`) hanya di `regulasi`, `berita`, dan `aspirasi`, supaya data yang terhapus tidak sengaja masih bisa dipulihkan dan jejak auditnya utuh.
- File PDF dan lampiran disimpan di disk privat `dokumen` (di luar `public/`) dengan nama acak (ULID). Gambar berita dan galeri disimpan di disk `public` dalam format WebP.

---

## 1. Pengguna & organisasi

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        boolean is_active
        timestamp last_login_at
    }
    periode {
        bigint id PK
        string nama "contoh: 2026/2027"
        string slug UK "2026-2027, untuk ?periode="
        string tema "tagline kepengurusan"
        date mulai
        date selesai
        boolean is_aktif "index"
        text sambutan_ketua
        string foto_bersama_path "WebP, disk public"
        string foto_bersama_caption "juga alt text"
    }
    komisi {
        bigint id PK
        string nama
        string singkatan "A, B, C"
        string slug UK
        text deskripsi
        tinyint urutan
    }
    fakultas {
        bigint id PK
        string nama
        string singkatan
        string slug UK
    }
    anggota {
        bigint id PK
        string nama
        string slug UK
        bigint fakultas_id FK
        string prodi
        smallint angkatan
        string foto_path "WebP"
        text bio
        string instagram "nullable"
    }
    keanggotaan {
        bigint id PK
        bigint anggota_id FK
        bigint periode_id FK
        bigint komisi_id FK "nullable: pimpinan tidak di komisi"
        string jabatan "enum JabatanAnggota"
        tinyint urutan
    }

    fakultas ||--o{ anggota : "asal"
    anggota ||--o{ keanggotaan : "menjabat"
    periode ||--o{ keanggotaan : "pada"
    komisi |o--o{ keanggotaan : "di"
```

`users` hanya berisi satu baris (satu akun admin). `activity_log` mengikuti skema bawaan paket, tidak digambar.

## 2. Regulasi & sidang

```mermaid
erDiagram
    regulasi {
        bigint id PK
        string jenis "peraturan, keputusan, ketetapan, rekomendasi"
        string nomor "03/PER/SEMA/XII/2026, nullable saat draf"
        smallint tahun
        string judul
        string slug UK
        text ringkasan
        string status "draf, pembahasan, berlaku, diubah, dicabut"
        date tanggal_ditetapkan "nullable"
        bigint komisi_id FK "komisi pengusul, nullable"
        bigint sidang_id FK "sidang pengesahan, nullable"
        timestamp published_at "null = belum tampil publik"
        int jumlah_unduh
        bigint created_by FK
        timestamp deleted_at
    }
    regulasi_versi {
        bigint id PK
        bigint regulasi_id FK
        smallint nomor_versi
        string file_path "disk dokumen, nama ULID"
        int file_size
        string file_sha256
        int jumlah_halaman
        text catatan_perubahan
        boolean is_terkini
        bigint uploaded_by FK
    }
    regulasi_relasi {
        bigint regulasi_id FK "regulasi baru"
        bigint terkait_id FK "regulasi lama"
        string jenis "mengubah, mencabut, merujuk"
    }
    sidang {
        bigint id PK
        string judul
        string slug UK
        string jenis "pleno, umum, istimewa, rapat_komisi, rdp"
        bigint periode_id FK
        bigint komisi_id FK "nullable, untuk rapat komisi"
        datetime mulai_at
        datetime selesai_at
        string lokasi
        text agenda
        string status "dijadwalkan, berlangsung, selesai, ditunda"
        timestamp published_at
    }
    notulensi {
        bigint id PK
        bigint sidang_id FK, UK "1:1"
        longtext isi
        text ringkasan_keputusan
        smallint hadir
        smallint total_anggota
        string file_path "PDF bertanda tangan, nullable"
        timestamp disahkan_at
        timestamp published_at
    }

    regulasi ||--|{ regulasi_versi : "punya versi"
    regulasi ||--o{ regulasi_relasi : "mengubah/mencabut"
    regulasi ||--o{ regulasi_relasi : "diubah/dicabut oleh"
    komisi |o--o{ regulasi : "mengusulkan"
    sidang |o--o{ regulasi : "mengesahkan"
    periode ||--o{ sidang : ""
    komisi |o--o{ sidang : "rapat komisi"
    sidang ||--o| notulensi : ""
```

## 3. Aspirasi

```mermaid
erDiagram
    kategori_aspirasi {
        bigint id PK
        string nama "Akademik, Fasilitas, UKT & Keuangan, Kemahasiswaan, Layanan, Lainnya"
        string slug UK
        bigint komisi_default_id FK "rute otomatis ke komisi"
        boolean is_aktif
    }
    aspirasi {
        bigint id PK
        string kode_tiket UK "ASP-26-7K4Q9M"
        ulid public_id UK "untuk tautan publik, BUKAN kode tiket"
        bigint kategori_id FK
        bigint fakultas_id FK "nullable"
        bigint komisi_id FK "index, diisi otomatis dari kategori"
        string judul
        text isi
        boolean is_anonim
        string nama_pengirim "NULL jika anonim"
        string email_pengirim "NULL jika anonim"
        string nim_pengirim "NULL jika anonim"
        string no_hp_pengirim "NULL jika anonim"
        smallint angkatan_pengirim "NULL jika anonim"
        string status "diterima, dikaji, ditindaklanjuti, selesai, ditolak"
        boolean is_publik "tampil di halaman Ditindaklanjuti"
        text ringkasan_publik "versi yang disunting admin untuk publik"
        timestamp status_changed_at
        timestamp deleted_at
    }
    aspirasi_lampiran {
        bigint id PK
        bigint aspirasi_id FK
        string file_path "nama ULID, EXIF dihapus"
        string mime
        int size
    }
    aspirasi_tanggapan {
        bigint id PK
        bigint aspirasi_id FK
        bigint user_id FK
        string tipe "internal atau publik"
        text isi
    }
    aspirasi_riwayat_status {
        bigint id PK
        bigint aspirasi_id FK
        string status_dari "nullable"
        string status_ke
        string keterangan_publik "tampil di timeline"
        bigint user_id FK "nullable, tidak tampil publik"
        timestamp created_at
    }

    kategori_aspirasi ||--o{ aspirasi : ""
    komisi ||--o{ kategori_aspirasi : "default"
    komisi |o--o{ aspirasi : "ditangani"
    fakultas |o--o{ aspirasi : "asal"
    aspirasi ||--o{ aspirasi_lampiran : ""
    aspirasi ||--o{ aspirasi_tanggapan : ""
    aspirasi ||--|{ aspirasi_riwayat_status : "timeline"
    users ||--o{ aspirasi_tanggapan : "menulis"
```

## 4. Konten publik, pengawasan & rekrutmen

```mermaid
erDiagram
    halaman {
        bigint id PK
        string judul
        string slug UK "tentang, visi-misi, dasar-hukum"
        longtext isi
    }
    berita {
        bigint id PK
        string judul
        string slug UK
        string kategori "kegiatan, sidang, pengumuman, opini"
        text ringkasan
        longtext isi
        string cover_path "WebP"
        string status "draf, terbit"
        timestamp published_at
        bigint author_id FK
        timestamp deleted_at
    }
    galeri {
        bigint id PK
        string judul
        string slug UK
        date tanggal
        text deskripsi
        bigint sidang_id FK "nullable"
        timestamp published_at
    }
    galeri_foto {
        bigint id PK
        bigint galeri_id FK
        string path "WebP"
        string alt_text "wajib"
        string caption
        smallint urutan
    }
    laporan_kinerja {
        bigint id PK
        bigint periode_id FK
        string jenis "pengawasan_bem, kinerja_sema, lpj"
        string judul
        string slug UK
        tinyint semester "1 atau 2"
        text ringkasan
        string file_path
        timestamp published_at
    }
    pengawasan_proker {
        bigint id PK
        bigint periode_id FK
        bigint laporan_kinerja_id FK "nullable"
        string lembaga "BEM Universitas"
        string nama_program
        string status "berjalan, sesuai, terlambat, tidak_terlaksana"
        tinyint progres "0-100"
        text catatan_publik
    }
    rekrutmen {
        bigint id PK
        bigint periode_id FK
        string judul
        string slug UK
        longtext deskripsi
        datetime buka_at
        datetime tutup_at
    }
    pendaftar {
        bigint id PK
        bigint rekrutmen_id FK
        string nama
        string nim
        string email
        string no_hp
        bigint fakultas_id FK
        string prodi
        smallint angkatan
        bigint pilihan_komisi_1_id FK
        bigint pilihan_komisi_2_id FK "nullable"
        text motivasi
        text pengalaman
        string cv_path "disk dokumen"
        string status "baru, seleksi_berkas, wawancara, diterima, ditolak"
    }
    pesan_kontak {
        bigint id PK
        string nama
        string email
        string subjek
        text pesan
        timestamp dibaca_at
    }

    users ||--o{ berita : "menulis"
    galeri ||--|{ galeri_foto : ""
    sidang |o--o{ galeri : "dokumentasi"
    periode ||--o{ laporan_kinerja : ""
    periode ||--o{ pengawasan_proker : ""
    laporan_kinerja |o--o{ pengawasan_proker : "dirangkum di"
    periode ||--o{ rekrutmen : ""
    rekrutmen ||--o{ pendaftar : ""
    fakultas ||--o{ pendaftar : ""
    komisi ||--o{ pendaftar : "pilihan"
```

---

## Alasan relasi

- **`anggota` dipisah dari `keanggotaan`.** Satu orang bisa menjabat di beberapa periode dengan jabatan berbeda (anggota Komisi B tahun ini, Ketua Komisi tahun depan). Filter "Struktur per periode" cukup membaca `keanggotaan WHERE periode_id = ?`, dan riwayat jabatan tidak hilang saat periode berganti.
- **Satu akun admin**: tabel `users` tidak punya kolom komisi atau role. Semua aspirasi terlihat oleh admin; pembagian kerja antarkomisi dilakukan lewat kolom `aspirasi.komisi_id` (filter - **`users.komisi_id`** adalah dasar policy "Admin Komisi hanya melihat aspirasi komisinya": `AspirasiPolicy` dan query Filament membandingkan `aspirasi.komisi_id = user.komisi_id`. Satu kolom saja (bukan pivot) karena satu admin memegang satu komisi. aksi "Pindah komisi").
- **`regulasi_versi` terpisah.** Teks hukum berubah lewat amandemen, dan versi lama tetap harus bisa diunduh demi transparansi dan audit. `is_terkini` menandai versi yang ditampilkan secara default.
- **`regulasi_relasi` (self many-to-many)** menyimpan informasi "Peraturan No. 3/2026 mencabut Peraturan No. 1/2025". Halaman detail bisa menampilkan "Dicabut oleh …" sehingga mahasiswa tidak berpegang pada aturan yang sudah tidak berlaku.
- **`kategori_aspirasi.komisi_default_id`.** Aspirasi langsung diarahkan ke komisi yang tepat saat dikirim. Pimpinan masih bisa memindahkannya di admin.
- **`aspirasi_tanggapan.tipe` (internal/publik) dalam satu tabel**, bukan dua kolom di `aspirasi`. Satu aspirasi bisa punya banyak catatan. Halaman publik memakai scope `->publik()` yang selalu memfilter `tipe = 'publik'`, ditambah Pest test yang memastikan catatan internal tidak pernah muncul.
- **`aspirasi_riwayat_status` terpisah dari `activity_log`.** Activity log berisi siapa yang mengubah (data internal) dan dipakai auditor. Riwayat status berisi apa yang boleh dilihat pengirim (tanggal + keterangan publik) dan menjadi sumber timeline. Keduanya ditulis sekaligus oleh `UbahStatusAspirasi` action.
- **`aspirasi.public_id` (ULID) terpisah dari `kode_tiket`.** Kode tiket berfungsi seperti kata sandi: siapa pun yang memegangnya bisa melihat progresnya. Kode itu tidak boleh muncul di URL publik, sitemap, atau halaman "Ditindaklanjuti", jadi tautan publik memakai `public_id`.
- **`notulensi` 1:1 dengan `sidang`.** Notulensi punya alur pengesahan dan publikasi sendiri (`disahkan_at`, `published_at`), sehingga jadwal sidang bisa tampil lebih dulu sebelum notulensinya selesai.

## Anonimitas aspirasi (keputusan desain)

- **Tidak ada kolom IP atau hash IP di tabel `aspirasi`.** Throttle memakai `RateLimiter` dengan kunci `hash_hmac('sha256', $ip, config('app.key'))` yang hanya disimpan di cache dan kedaluwarsa sendiri (misalnya 1 jam). Dengan begitu, isi database tidak bisa dipakai untuk menghubungkan aspirasi ke perangkat tertentu, termasuk oleh admin yang memegang app key.
- Bila `is_anonim = true`, `KirimAspirasi` action **membuang** nama, email, dan NIM sebelum disimpan, walaupun request mengirimkannya. Ini juga dikunci lewat Pest test.
- Lampiran: nama file asli tidak disimpan (bisa berisi nama orang, misalnya `foto_budi.jpg`). Metadata EXIF gambar (lokasi GPS, model HP) dihapus saat dikonversi ke WebP. PDF tidak diubah, jadi form akan menampilkan peringatan.
- Kode tiket memakai 6 karakter Crockford Base32 (sekitar 1 miliar kemungkinan), digabung dengan rate limit di halaman lacak (10 percobaan/menit). Dengan kombinasi ini, menebak kode tiket orang lain secara brute force tidak praktis.

## Index & alasannya

| Tabel | Index | Alasan |
|---|---|---|
| `regulasi` | `slug` UNIQUE | Route model binding `/regulasi/{slug}`. |
| | `(status, jenis, tahun)` | Filter utama arsip. Urutan kolom mengikuti filter yang paling sering dipakai: hampir semua query publik memakai `status` (berlaku/diubah/dicabut, draf disembunyikan), lalu jenis, lalu tahun. Index ini juga melayani query yang hanya memakai `status` atau `status + jenis`. |
| | `tahun`, `jenis` (tunggal) | Untuk dropdown filter (`SELECT DISTINCT tahun`) dan filter yang tidak memakai status (di admin). |
| | `published_at` | Urutan "terbaru" di beranda dan sitemap. |
| | FULLTEXT `(judul, ringkasan)` | Pencarian arsip. `LIKE '%kata%'` tidak bisa memakai index dan akan lambat saat dokumen bertambah. |
| `regulasi_versi` | `(regulasi_id, is_terkini)` | Mengambil versi terkini tiap regulasi di daftar arsip (eager load tanpa N+1). |
| `regulasi_relasi` | PK `(regulasi_id, terkait_id)`, index `terkait_id` | Query dua arah: "mencabut apa" dan "dicabut oleh apa". |
| `aspirasi` | `kode_tiket` UNIQUE | Pencarian lacak tiket harus instan dan kodenya dijamin unik. |
| | `public_id` UNIQUE | Tautan publik. |
| | `(komisi_id, status)` | Query paling sering di admin: "aspirasi komisi saya yang berstatus X". Index ini juga melayani filter `komisi_id` saja. |
| | `status` | Statistik beranda (hitung per status) dan filter pimpinan lintas komisi. |
| | `(is_publik, status_changed_at)` | Halaman "Aspirasi yang Ditindaklanjuti", diurutkan dari yang terbaru. |
| | `created_at` | Laporan per periode dan statistik semester. |
| `aspirasi_tanggapan` | `(aspirasi_id, tipe)` | Memisahkan tanggapan publik dan internal dalam satu lookup. |
| `aspirasi_riwayat_status` | `(aspirasi_id, created_at)` | Timeline diurutkan berdasarkan waktu. |
| `sidang` | `slug` UNIQUE, `mulai_at`, `(status, mulai_at)` | Agenda mendatang di beranda (`status = dijadwalkan AND mulai_at >= now()`). |
| `keanggotaan` | `(periode_id, komisi_id)`, UNIQUE `(anggota_id, periode_id)` | Filter struktur per periode dan per komisi. Unique mencegah satu orang tercatat dua kali dalam periode yang sama. |
| `berita` | `slug` UNIQUE, `(status, published_at)`, FULLTEXT `(judul, ringkasan)` | Daftar berita terbit dan pencarian live. |
| `pendaftar` | UNIQUE `(rekrutmen_id, nim)`, `status` | Satu NIM hanya bisa mendaftar sekali per rekrutmen. Filter tahap seleksi. |
| `periode` | `is_aktif` | Hampir setiap halaman memuat periode aktif (biasanya di-cache). |

Semua foreign key memakai `constrained()`, yang otomatis membuat index. Aturan hapusnya: `cascadeOnDelete` untuk tabel anak murni (`regulasi_versi`, `aspirasi_lampiran`, `galeri_foto`), dan `restrictOnDelete` untuk data rujukan (`komisi`, `periode`, `kategori_aspirasi`), supaya menghapus komisi tidak ikut menghapus aspirasi.

**Catatan FULLTEXT dan test:** SQLite (database bawaan Pest) tidak mendukung index FULLTEXT. Migration akan membuat index ini hanya bila driver-nya `mysql`, dan scope `cari()` di model memakai `whereFullText` di MySQL serta `LIKE` di SQLite. Perilaku pencarian tetap sama dan test tetap cepat.
