# Panduan Admin Website SEMA-FSH UIN Alauddin Makassar

Panduan ini untuk pengurus yang memegang akun admin. Tidak perlu bisa pemrograman.

**Akun admin hanya satu** dan bisa mengubah semua isi situs. Tentukan satu penanggung jawab per periode. Bila akun
dipakai bergantian, audit log tetap mencatat satu nama yang sama, jadi sepakati siapa mengerjakan apa.

## Daftar isi

1. [Masuk dan mengamankan akun](#1-masuk-dan-mengamankan-akun)
2. [Pekerjaan rutin](#2-pekerjaan-rutin)
3. [Menangani aspirasi](#3-menangani-aspirasi)
4. [Meninjau kiriman opini](#4-meninjau-kiriman-opini)
5. [Menulis berita](#5-menulis-berita)
6. [Mengunggah dokumen Law & Track](#6-mengunggah-dokumen-law--track)
7. [Sidang, pengawasan, dan laporan](#7-sidang-pengawasan-dan-laporan)
8. [Galeri dan halaman Tentang](#8-galeri-dan-halaman-tentang)
9. [Pengurus dan pergantian periode](#9-pengurus-dan-pergantian-periode)
10. [Rekrutmen](#10-rekrutmen)
11. [Kalau ada masalah](#11-kalau-ada-masalah)
12. [Serah terima akun](#12-serah-terima-akun)

---

## 1. Masuk dan mengamankan akun

1. Buka alamat situs ditambah `/admin`, misalnya `https://semafsh-uinam.com/admin`.
2. Masukkan email dan kata sandi admin.
3. Setelah masuk, Anda melihat **Dasbor**: jumlah aspirasi baru, aspirasi yang sedang dikawal, regulasi berlaku, dan
   sidang 30 hari ke depan.

**Mengganti nama, email, atau kata sandi:** klik foto/inisial di kanan atas, pilih **Profil**, ubah, lalu **Simpan**.

Aturan aman:

- Pakai kata sandi minimal 10 karakter, campuran huruf dan angka, yang tidak dipakai di akun lain.
- Jangan kirim kata sandi lewat grup WhatsApp.
- Selalu keluar setelah memakai komputer bersama. Panel ini berisi data pribadi mahasiswa.

Tombol **Lihat situs ↗** di kanan atas membuka situs publik di tab baru.

## 2. Pekerjaan rutin

Situs **tidak mengirim email pemberitahuan** ke admin. Jadi panel harus dibuka secara rutin.

| Kapan | Yang dicek | Menu |
|---|---|---|
| Setiap hari kerja | Aspirasi baru (angka di samping menu) | Aspirasi → Aspirasi |
| Setiap hari kerja | Pesan dari halaman Kontak | Aspirasi → Pesan Kontak |
| 2–3 kali seminggu | Opini yang menunggu tinjauan | Konten → Rubrik Opini |
| Setelah kegiatan | Berita dan foto | Konten → Berita, Galeri |
| Setelah sidang | Status sidang, notulensi, dokumen hasil | Legislasi |
| Awal periode | Periode, pengurus, foto bersama | Organisasi |

**Arti tanggal tampil.** Beberapa isian memakai tanggal untuk mengatur kapan sesuatu muncul di situs (**Tampil publik
sejak**, **Terbit pada**). Tanggal yang sudah lewat berarti langsung tampil; tanggal nanti berarti terjadwal. Kosong
berarti belum tampil, kecuali di Rubrik Opini: di sana tanggal kosong diisi otomatis saat opini diterbitkan.

**Isian Slug** adalah bagian akhir alamat halaman. Bila ada tulisan "Kosongkan untuk otomatis", biarkan kosong. Jangan
mengubah slug yang sudah terbit karena tautan yang sudah dibagikan akan rusak.

## 3. Menangani aspirasi

Menu **Aspirasi → Aspirasi**. Klik satu baris untuk membukanya. Empat tombol ada di bagian atas halaman.

### Alur status

| Status | Dipakai saat |
|---|---|
| Diterima | Otomatis saat aspirasi masuk |
| Dikaji | Komisi mulai memeriksa dan mengumpulkan data |
| Ditindaklanjuti | Sudah disampaikan ke pihak terkait dan sedang dikawal |
| Selesai | Ada hasil nyata |
| Tidak dapat ditindaklanjuti | Di luar kewenangan SEMA; arahkan ke unit yang tepat |

### Langkah

1. Baca isi dan lampirannya. Bila salah alamat, klik **Pindah komisi**.
2. Klik **Ubah status**, pilih status, lalu tulis **Keterangan untuk timeline publik**. Bila dikosongkan, situs memakai
   kalimat bawaan.
3. Klik **Tambah tanggapan** bila perlu, dan **periksa tipenya**:
   - **Catatan internal**: hanya terlihat admin.
   - **Balasan publik**: terlihat oleh pengirim saat melacak tiketnya.
4. Setelah berstatus Ditindaklanjuti atau Selesai, aspirasi boleh ditampilkan di halaman **Bank Aspirasi**: klik
   **Atur publikasi**, nyalakan **Tampilkan di halaman publik**, dan tulis **Ringkasan publik**.

### Menjaga kerahasiaan pengirim

- Aspirasi anonim memang tidak menyimpan nama, NIM, atau email. Admin tidak bisa melacaknya. Hubungi pengirim hanya
  lewat balasan publik.
- Data pengirim yang memilih beridentitas hanya untuk tindak lanjut. Jangan disebarkan, termasuk lewat tangkapan layar.
- Isi asli aspirasi tidak pernah tampil di Bank Aspirasi, hanya ringkasan yang Anda tulis. Hapus nama, kelas, angkatan,
  tanggal spesifik, dan detail lain yang bisa mengungkap pengirim.

Contoh ringkasan yang baik: *"Mahasiswa mengeluhkan pendingin ruangan yang rusak di salah satu ruang kuliah. SEMA telah
menyampaikannya kepada pihak fakultas dan perbaikan sudah dijadwalkan."*

**Kategori Aspirasi** mengatur pilihan di formulir dan komisi tujuannya. Untuk menyembunyikan satu kategori, matikan
**Aktif di form publik**.

**Pesan Kontak:** klik **Lihat** untuk membaca (otomatis bertanda dibaca), lalu **Balas** untuk membuka aplikasi email.

## 4. Meninjau kiriman opini

Menu **Konten → Rubrik Opini**. Kiriman pengunjung selalu berstatus **Menunggu tinjauan** dan tidak tampil sebelum Anda
terbitkan.

1. Saring dengan status **Menunggu tinjauan**, lalu klik **Ubah** pada tulisan yang dipilih.
2. Bila penulis mengirim berkas, unduh lewat tombol **Naskah** di daftar, lalu tempel isinya ke kolom **Isi**.
   Kolom ini wajib diisi sebelum terbit.
3. Periksa: tulisan asli, tidak menyerang pribadi, tidak memuat data pribadi orang lain, dan sumber fakta jelas.
4. Isi **Kategori**, tambahkan **Foto penulis** bila ada, ubah **Status** menjadi **Terbit**, lalu **Simpan**.

Bila tidak layak, pilih **Tidak dimuat**. Situs tidak memberi tahu penulis; kabari lewat **Kontak penulis** bila diisi.
Kontak ini hanya terlihat admin.

## 5. Menulis berita

Menu **Konten → Berita → Buat berita**.

1. Isi **Judul**, **Ringkasan** (1–2 kalimat, tampil di kartu berita dan Google), dan **Isi**.
2. Pilih **Kategori**.
3. Unggah **Gambar sampul** mendatar, maksimal 4 MB. Situs mengecilkannya otomatis.
4. Isi **Teks alternatif sampul**: apa yang terlihat di gambar, untuk pembaca layar. Contoh: "Pengurus SEMA berfoto
   bersama dekan di ruang senat".
5. Ubah **Status** menjadi **Terbit**. Selama masih **Draf**, berita tidak tampil. Klik **Buat**.

Menempel dari Word kadang membawa format aneh. Tempel dengan `Ctrl + Shift + V`, lalu rapikan dengan tombol di editor.

Berita, opini, dan regulasi yang terhapus masih bisa dikembalikan: buka saringan data terhapus di tabel, centang
barisnya, lalu pilih **Pulihkan**. Data di menu lain **hilang permanen** bila dihapus.

## 6. Mengunggah dokumen Law & Track

Menu **Legislasi → Regulasi**. Pengisian dilakukan dua tahap: simpan identitas dokumen dulu, baru unggah PDF.

1. Klik **Buat**, isi **Jenis**, **Nomor**, **Penerbit**, **Judul**, **Ringkasan**, dan **Tahun**.
2. Pilih **Status**:

   | Status | Arti |
   |---|---|
   | Draf | Tidak pernah tampil di situs |
   | Dalam pembahasan | Tampil, belum berlaku |
   | Berlaku | Sudah sah dan berlaku |
   | Diubah | Sudah diubah oleh aturan lain |
   | Dicabut | Tidak berlaku lagi |

3. Isi **Tampil publik sejak**, lalu klik **Buat**.
4. Buka lagi dokumennya. Di bagian bawah, klik **Unggah versi baru** dan pilih PDF (maksimal 15 MB).

**Ada perbaikan naskah?** Jangan membuat dokumen baru. Klik **Unggah versi baru** dan tulis **Catatan perubahan**;
versi terakhir otomatis menjadi yang terkini.

**Aturan ini mengubah atau mencabut aturan lain?** Klik **Tambah relasi**, pilih dokumennya, tentukan hubungannya
(Mengubah, Mencabut, atau Merujuk). Setelah itu, ubah sendiri status dokumen lamanya.

> Sebelum mengunggah, periksa apakah PDF memuat NIM, nomor telepon, alamat, atau tanda tangan mahasiswa yang tidak
> perlu dipublikasikan. Dokumen yang tampil bisa diunduh siapa saja.

## 7. Sidang, pengawasan, dan laporan

**Sidang** (Legislasi)

1. Sebelum sidang: isi judul, jenis, waktu, lokasi, dan **Agenda** (satu poin per baris).
2. Setelah sidang: ubah status menjadi **Selesai**, lalu isi bagian **Notulensi**: keputusan (satu per baris), jumlah
   hadir, isi notulensi, dan PDF bertanda tangan bila ada.
3. Notulensi baru tampil setelah **Notulensi tampil sejak** diisi.

**Pengawasan Proker** (Legislasi): catat program kerja lembaga yang diawasi, statusnya, dan **Progres** (0–100%).
**Catatan publik** tampil di situs, jadi tulis yang faktual dan bisa dibuktikan. Kolom **Lembaga** perlu diperiksa
setiap kali menambah data karena terisi otomatis.

**Laporan Kinerja & LPJ** (Legislasi): pilih jenis, isi judul dan ringkasan, unggah PDF, lalu isi **Tampil publik
sejak**.

## 8. Galeri dan halaman Tentang

**Galeri** (Konten): satu album untuk satu kegiatan. Setiap foto wajib punya **Teks alternatif**. Urutan foto bisa
digeser. Pastikan orang di foto tidak keberatan fotonya dipublikasikan.

**Halaman** (Konten): halaman **Tentang** berisi visi, misi, fungsi, tugas, wewenang, sejarah, dan filosofi logo, dibagi
dalam tiga tab. **Jangan mengubah slug `tentang`**, karena halaman Tentang akan kehilangan isinya.

## 9. Pengurus dan pergantian periode

Semua ada di grup **Organisasi**.

**Menambah pengurus:** buka **Anggota → Buat**, isi nama, program studi, angkatan, dan foto (tegak, rasio 4:5). Lalu di
**Riwayat jabatan** klik **Tambah jabatan** dan pilih periode, jabatan, dan komisi. Komisi dikosongkan untuk pimpinan.
Tanpa jabatan di periode aktif, orang itu tidak tampil di halaman Pengurus.

**Saat periode berganti**, kerjakan berurutan:

1. **Periode → Buat**: isi nama (misalnya `2026/2027`), slug (`2026-2027`), tanggal mulai dan selesai, tema, sambutan
   ketua, dan foto bersama. **Jangan nyalakan Periode aktif dulu.**
2. **Anggota**: tambahkan pengurus baru. Untuk pengurus lama yang lanjut, buka datanya dan tambahkan jabatan baru;
   jangan hapus jabatan lama supaya riwayatnya tetap ada.
3. Periksa **Komisi** bila nama atau tugasnya berubah.
4. Kembali ke **Periode**, nyalakan **Periode aktif**. Periode lama otomatis tidak aktif, dan situs beralih ke pengurus
   baru.
5. Lakukan [serah terima akun](#12-serah-terima-akun).

Jangan menghapus periode, komisi, atau program studi yang masih dipakai data lain. Untuk memperbaiki nama, pilih
**Ubah**.

## 10. Rekrutmen

1. **Organisasi → Rekrutmen → Buat**: isi judul, deskripsi, persyaratan (ketik lalu Enter), serta tanggal **Dibuka**
   dan **Ditutup**. Formulir buka dan tutup sendiri mengikuti tanggal itu.
2. Pendaftar muncul di bagian bawah halaman rekrutmen. Klik **CV** untuk membuka berkas dan **Seleksi** untuk mengubah
   status serta menulis catatan panitia (tidak terlihat pendaftar).
3. Untuk banyak pendaftar sekaligus, centang namanya lalu pilih **Ubah status**.

Situs tidak mengabari pendaftar. Hubungi mereka lewat email atau WhatsApp yang tercantum.

## 11. Kalau ada masalah

| Masalah | Coba ini |
|---|---|
| Tulisan sudah disimpan tetapi tidak tampil | Periksa status (**Terbit**, bukan Draf) dan tanggal tampilnya (tidak kosong, tidak di masa depan) |
| Dokumen tampil tetapi tidak bisa diunduh | PDF belum diunggah. Kolom **Versi PDF** di daftar Regulasi menunjukkan 0 |
| Aspirasi tidak muncul di Bank Aspirasi | Tiga syarat harus terpenuhi: status Ditindaklanjuti/Selesai, publikasi dinyalakan, ringkasan terisi |
| Gambar atau PDF ditolak | Periksa ukurannya: gambar 4 MB (foto bersama 8 MB), PDF 15 MB |
| Terlalu banyak percobaan masuk | Tunggu sekitar satu menit, lalu coba lagi |
| Lupa kata sandi | Tidak ada tombol "lupa kata sandi". Minta pengelola server menjalankan perintah di bawah |
| Situs tidak bisa dibuka atau muncul "500" | Catat waktu dan alamat halamannya, lalu hubungi pengelola server |

Perintah untuk pengelola server, dijalankan di folder situs. Perintah ini memperbarui akun yang ada, bukan membuat akun
kedua:

```bash
php artisan sema:admin
```

**Sistem → Audit Log** menampilkan perubahan yang tercatat, terutama pada aspirasi dan regulasi: apa yang berubah dan
kapan. Catatan ini hanya bisa dibaca dan disimpan 365 hari.

## 12. Serah terima akun

Dilakukan setiap pergantian penanggung jawab:

- [ ] Selesaikan atau catat aspirasi dan opini yang masih menunggu.
- [ ] Dampingi admin baru memakai panel sekali dengan panduan ini.
- [ ] Admin baru membuka **Profil**, mengganti nama, email, dan kata sandi di perangkatnya sendiri.
- [ ] Admin lama memastikan sudah tidak bisa masuk.
- [ ] Serahkan kontak pengelola server serta akses domain dan hosting.
