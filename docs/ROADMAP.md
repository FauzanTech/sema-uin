# Roadmap & Prompt per Tahap — Website SEMA

## Status

| Tahap | Status |
|---|---|
| 1 Konsep desain | ✅ |
| 2 ERD, route, komponen | ✅ |
| 3 Setup proyek | ✅ |
| 4a Beranda | ✅ |
| 4b Kotak Aspirasi (stepper 3 langkah, honeypot, rate limit HMAC, lampiran WebP) | ✅ |
| 5 Lacak tiket, aspirasi publik, arsip regulasi + PDF, sidang (kalender) + notulensi, Tentang, Struktur (bagan), Komisi, Pengawasan, Berita, Rekrutmen multi-step, Galeri, Kontak | ✅ |
| 6 Filament: 16 resource, satu akun admin (`sema:admin`), audit log read-only, dasbor | ✅ |
| 7 SEO (meta, OG, JSON-LD, sitemap), cache, 147 test Pest, `docs/DEPLOY.md` | ✅ |
| 8 Penyesuaian dengan semafsh-uinam.com: identitas & palet nila, Rubrik Opini, Program, Law & Track, WhatsApp, redirect URL lama, impor data asli, panggung dihapus | ✅ |

Sisa pekerjaan non-kode: cek data pengurus & kontak bersama SEMA-FSH, lalu deploy.

Simpan file ini di `docs/ROADMAP.md`. Tempel prompt tiap tahap ke Claude Code satu per satu.
Mulai sesi baru (`/clear`) setiap ganti tahap supaya konteks tetap bersih; CLAUDE.md tetap terbaca.
Untuk tahap besar, tekan Shift+Tab sampai masuk "plan mode" supaya Claude menyusun rencana dulu sebelum mengubah file.

---

## Tahap 1 — Konsep desain
```
Baca CLAUDE.md. Usulkan konsep desain website SEMA: palet warna (light & dark, dengan kode hex dan
cek kontras WCAG AA), pasangan font (heading + body, dari Google Fonts atau Bunny Fonts),
gaya komponen (kartu, tombol, badge, tabel dokumen), dan 3 contoh animasi beserta kodenya.
Buat juga satu file HTML statis `docs/design-preview.html` supaya aku bisa melihat palet,
tipografi, dan komponennya di browser. Jangan buat proyek Laravel dulu.
```

## Tahap 2 — ERD, route, daftar component
```
Rancang ERD lengkap (tulis di docs/erd.md dalam format Mermaid), daftar route publik dan admin,
dan daftar Livewire component + Blade component. Sertakan alasan untuk index DB dan relasi.
Belum menulis migration.
```

## Tahap 3 — Setup proyek
```
Buat proyek Laravel 12 di folder ini. Pasang Livewire 3, Tailwind 4 (@theme + design tokens
dari Tahap 1), Filament 4, spatie/laravel-permission, spatie/laravel-activitylog, Pest.
Buat layout utama, navbar (mobile-first, menu drawer), footer, dan toggle dark mode tanpa kedip
(flash) saat reload. Jalankan test dan build sampai lolos, lalu tunjukkan perintah yang kamu jalankan.
```

## Tahap 4a — Beranda
```
Bangun halaman Beranda: hero, statistik dengan counter (aspirasi masuk/ditindaklanjuti,
regulasi terbit, sidang digelar), aspirasi terbaru yang ditindaklanjuti, regulasi terbaru,
agenda sidang, CTA kirim aspirasi. Buat migration, model, factory, seeder yang dibutuhkan.
```

## Tahap 4b — Kotak Aspirasi
```
Bangun Kotak Aspirasi: form (anonim opsional, kategori, fakultas, pesan, lampiran) dengan
Form Object, validasi realtime, honeypot, throttle, IP disimpan sebagai hash. Setelah kirim,
tampilkan kode tiket. Tulis Pest test untuk pengiriman, anonimitas, dan rate limit.
```

## Tahap 5 — Fitur dinamis
```
Bangun: (1) pelacakan aspirasi via kode tiket dengan timeline Diterima → Dikaji →
Ditindaklanjuti → Selesai, (2) halaman publik "Aspirasi yang Ditindaklanjuti",
(3) arsip regulasi dengan pencarian + filter jenis/tahun/status + preview & unduh PDF,
(4) halaman sidang & rapat dengan notulensi. Lalu halaman lain: Tentang, Struktur & Anggota
(filter periode), Pengawasan & Laporan Kinerja, Berita (pencarian live), Open Recruitment
(form multi-step), Galeri, Kontak. Kerjakan satu fitur per giliran dan berhenti setelah tiap fitur.
```

## Tahap 6 — Admin Filament & audit log
```
Buat resource Filament: regulasi (versi, status, upload PDF), sidang & notulensi, berita,
anggota/komisi, periode, laporan kinerja, aspirasi (assign komisi, ubah status, catatan internal
vs balasan publik, tandai tampil publik). Buat 5 role dan policy-nya. Pasang activitylog untuk
regulasi dan status aspirasi. Tulis Pest test otorisasi: Admin Komisi tidak bisa melihat aspirasi komisi lain.
```

## Tahap 7 — Optimasi, SEO, test, deploy
```
Tambahkan meta dinamis, Open Graph, sitemap, cache query, konversi gambar ke WebP, wire:lazy.
Lengkapi Pest test untuk aspirasi, pelacakan tiket, otorisasi admin, pencarian regulasi.
Tulis docs/DEPLOY.md untuk hosting [shared hosting cPanel / VPS], termasuk queue, storage:link,
cron scheduler, dan backup database.
```
