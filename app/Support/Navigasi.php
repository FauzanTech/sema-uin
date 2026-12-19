<?php

namespace App\Support;

/**
 * Satu sumber daftar menu untuk navbar, drawer mobile, dan footer.
 * Path mengikuti docs/routes-components.md. Halaman yang belum dibangun
 * masih 404 sampai tahapnya dikerjakan.
 */
class Navigasi
{
    /** Menu utama di navbar desktop. */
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

    /** Menu aspirasi (drawer & footer). */
    public static function aspirasi(): array
    {
        return [
            ['label' => 'Kirim Aspirasi', 'path' => '/aspirasi', 'exact' => true],
            ['label' => 'Lacak Tiket', 'path' => '/aspirasi/lacak'],
            ['label' => 'Aspirasi Ditindaklanjuti', 'path' => '/aspirasi/ditindaklanjuti'],
        ];
    }

    /** Menu tambahan (drawer & footer). */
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
}
