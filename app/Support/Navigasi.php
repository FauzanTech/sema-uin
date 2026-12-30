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
                'label' => 'Tentang',
                'judul' => 'Kenali SEMA-FSH',
                'deskripsi' => 'Siapa kami, apa peran kami, dan siapa yang mewakilimu.',
                'items' => [
                    ['label' => 'Tentang Organisasi', 'path' => '/tentang', 'ikon' => 'gedung', 'deskripsi' => 'Profil, visi-misi, dan fungsi lembaga.'],
                    ['label' => 'Pengurus', 'path' => '/struktur', 'ikon' => 'grup', 'deskripsi' => 'Pimpinan, komisi, dan anggota per periode.'],
                    ['label' => 'Galeri', 'path' => '/galeri', 'ikon' => 'foto', 'deskripsi' => 'Dokumentasi sidang dan kegiatan.'],
                ],
                'sorotan' => ['label' => 'Open Recruitment', 'path' => '/rekrutmen', 'teks' => 'Mau ikut mengawal kebijakan kampus? Lihat rekrutmen anggota yang sedang dibuka.'],
            ],
            [
                'label' => 'Program',
                'judul' => 'Aspirasi & Opini',
                'deskripsi' => 'Sampaikan keresahan dan pemikiranmu, lalu pantau hasilnya.',
                'items' => [
                    ['label' => 'Kirim Aspirasi', 'path' => '/aspirasi', 'exact' => true, 'ikon' => 'megafon', 'deskripsi' => 'Bisa anonim, dan dapat kode tiket.'],
                    ['label' => 'Bank Aspirasi', 'path' => '/aspirasi/ditindaklanjuti', 'ikon' => 'centang', 'deskripsi' => 'Aspirasi yang sudah ditanggapi.'],
                    ['label' => 'Lacak Tiket', 'path' => '/aspirasi/lacak', 'ikon' => 'tiket', 'deskripsi' => 'Lihat sudah sampai mana aspirasimu.'],
                    ['label' => 'Rubrik Opini', 'path' => '/opini', 'exact' => true, 'ikon' => 'pena', 'deskripsi' => 'Tulisan dan pandangan mahasiswa.'],
                    ['label' => 'Kirim Opini', 'path' => '/opini/kirim', 'ikon' => 'kirim', 'deskripsi' => 'Tulis langsung atau unggah naskah.'],
                ],
                'sorotan' => ['label' => 'Program Kami', 'path' => '/program', 'teks' => 'Belum yakin harus lewat mana? Lihat beda aspirasi dan opini di sini.'],
            ],
            [
                'label' => 'Law & Track',
                'judul' => 'Law & Track',
                'deskripsi' => 'Peraturan yang berlaku di kampus, sidang, dan hasil pengawasan.',
                'items' => [
                    ['label' => 'Arsip Peraturan', 'path' => '/regulasi', 'ikon' => 'timbangan', 'deskripsi' => 'Undang-undang, keputusan, edaran, dan pedoman.'],
                    ['label' => 'Sidang & Rapat', 'path' => '/sidang', 'ikon' => 'palu', 'deskripsi' => 'Jadwal, agenda, notulensi, dan hasil keputusan.'],
                    ['label' => 'Pengawasan & Laporan', 'path' => '/pengawasan', 'ikon' => 'mata', 'deskripsi' => 'Progres program kerja eksekutif dan LPJ.'],
                ],
                'sorotan' => ['label' => 'Cari peraturan', 'path' => '/regulasi', 'teks' => 'Saring berdasarkan jenis dan tahun, lalu baca atau unduh PDF-nya.'],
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
            ['label' => 'Pengurus', 'path' => '/struktur'],
            ['label' => 'Law & Track', 'path' => '/regulasi'],
            ['label' => 'Sidang', 'path' => '/sidang'],
            ['label' => 'Pengawasan', 'path' => '/pengawasan'],
            ['label' => 'Berita', 'path' => '/berita'],
        ];
    }

    /** Aspirasi & opini (footer "Program"). */
    public static function program(): array
    {
        return self::grup()[1]['items'];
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
