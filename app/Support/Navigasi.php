<?php

namespace App\Support;

/**
 * Satu sumber daftar menu untuk navbar (mega menu), drawer mobile, dan footer.
 */
class Navigasi
{
    /**
     * Grup mega menu desktop. Tiap grup punya kartu sorotan (seperti
     * referensi portal SEMA) agar fitur utama mudah ditemukan.
     */
    public static function grup(): array
    {
        return [
            [
                'label' => 'Profil',
                'judul' => 'Kenali SEMA',
                'deskripsi' => 'Siapa kami, apa wewenang kami, dan siapa yang mewakilimu.',
                'items' => [
                    ['label' => 'Tentang SEMA', 'path' => '/tentang', 'ikon' => 'gedung', 'deskripsi' => 'Tugas, fungsi, wewenang, visi-misi, dan filosofi logo.'],
                    ['label' => 'Struktur & Anggota', 'path' => '/struktur', 'ikon' => 'grup', 'deskripsi' => 'Pimpinan, komisi, dan anggota per periode.'],
                    ['label' => 'Galeri', 'path' => '/galeri', 'ikon' => 'foto', 'deskripsi' => 'Dokumentasi sidang dan kegiatan.'],
                ],
                'sorotan' => ['label' => 'Open Recruitment', 'path' => '/rekrutmen', 'teks' => 'Mau ikut mengawal kebijakan kampus? Lihat rekrutmen anggota yang sedang dibuka.'],
            ],
            [
                'label' => 'Legislasi',
                'judul' => 'Legislasi & Pengawasan',
                'deskripsi' => 'Produk hukum, sidang, dan hasil pengawasan eksekutif. Semua terbuka.',
                'items' => [
                    ['label' => 'Regulasi & Produk Hukum', 'path' => '/regulasi', 'ikon' => 'timbangan', 'deskripsi' => 'AD/ART, peraturan, keputusan, ketetapan.'],
                    ['label' => 'Sidang & Rapat', 'path' => '/sidang', 'ikon' => 'palu', 'deskripsi' => 'Jadwal, agenda, notulensi, dan hasil keputusan.'],
                    ['label' => 'Pengawasan & Laporan', 'path' => '/pengawasan', 'ikon' => 'mata', 'deskripsi' => 'Progres proker eksekutif dan LPJ SEMA.'],
                ],
                'sorotan' => ['label' => 'Arsip regulasi', 'path' => '/regulasi', 'teks' => 'Cari aturan berdasarkan jenis, tahun, dan status berlaku. Baca dan unduh PDF-nya.'],
            ],
            [
                'label' => 'Aspirasi',
                'judul' => 'Kotak Aspirasi',
                'deskripsi' => 'Sampaikan keresahanmu, pantau prosesnya sampai tuntas.',
                'items' => [
                    ['label' => 'Kirim Aspirasi', 'path' => '/aspirasi', 'exact' => true, 'ikon' => 'megafon', 'deskripsi' => 'Anonim, aman, dan dapat kode tiket.'],
                    ['label' => 'Lacak Tiket', 'path' => '/aspirasi/lacak', 'ikon' => 'tiket', 'deskripsi' => 'Lihat timeline status aspirasimu.'],
                    ['label' => 'Aspirasi Ditindaklanjuti', 'path' => '/aspirasi/ditindaklanjuti', 'ikon' => 'centang', 'deskripsi' => 'Daftar terbuka hasil pengawalan.'],
                ],
                'sorotan' => ['label' => 'Kirim sekarang', 'path' => '/aspirasi', 'teks' => 'Tiga langkah, kurang dari dua menit. Identitasmu tidak kami simpan.'],
            ],
        ];
    }

    /** Tautan tunggal di navbar desktop (di luar grup). */
    public static function tunggal(): array
    {
        return [
            ['label' => 'Berita', 'path' => '/berita'],
            ['label' => 'Kontak', 'path' => '/kontak'],
        ];
    }

    /** Menu utama (footer "Jelajahi"). */
    public static function utama(): array
    {
        return [
            ['label' => 'Tentang', 'path' => '/tentang'],
            ['label' => 'Struktur', 'path' => '/struktur'],
            ['label' => 'Regulasi', 'path' => '/regulasi'],
            ['label' => 'Sidang', 'path' => '/sidang'],
            ['label' => 'Pengawasan', 'path' => '/pengawasan'],
            ['label' => 'Berita', 'path' => '/berita'],
        ];
    }

    public static function aspirasi(): array
    {
        return self::grup()[2]['items'];
    }

    public static function lainnya(): array
    {
        return [
            ['label' => 'Galeri', 'path' => '/galeri'],
            ['label' => 'Open Recruitment', 'path' => '/rekrutmen'],
            ['label' => 'Kontak', 'path' => '/kontak'],
        ];
    }

    public static function aktif(array $item): bool
    {
        $p = trim($item['path'], '/');

        if ($p === '' || ($item['exact'] ?? false)) {
            return request()->is($p === '' ? '/' : $p);
        }

        return request()->is($p) || request()->is($p.'/*');
    }

    public static function grupAktif(array $grup): bool
    {
        foreach ($grup['items'] as $item) {
            if (self::aktif($item) || (($item['exact'] ?? false) && request()->is(trim($item['path'], '/').'/*'))) {
                return true;
            }
        }

        return false;
    }
}
