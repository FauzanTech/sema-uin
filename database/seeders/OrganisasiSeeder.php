<?php

namespace Database\Seeders;

use App\Enums\JabatanAnggota;
use App\Models\Anggota;
use App\Models\Fakultas;
use App\Models\Keanggotaan;
use App\Models\Komisi;
use App\Models\Periode;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Fakultas, komisi, periode, dan pengurus.
 *
 * Foto (opsional) — taruh file di database/seeders/assets/:
 *   - foto-bersama.jpg|png|webp          → foto bersama periode aktif
 *   - anggota/{slug-nama}.jpg|png|webp   → mis. anggota/muhammad-rizky-ramadhan.jpg
 * Semua dikonversi ke WebP (EXIF dibuang) dan disimpan di disk public.
 * Tanpa foto, situs menampilkan avatar inisial / panel pengganti.
 */
class OrganisasiSeeder extends Seeder
{
    private const ASSETS = __DIR__.'/assets';

    public function run(ImageService $image): void
    {
        $fakultas = $this->fakultas();
        $komisi = $this->komisi();
        [$lalu, $aktif] = $this->periode($image);

        $this->pengurusAktif($aktif, $komisi, $fakultas, $image);
        $this->pengurusLalu($lalu, $komisi, $fakultas);
    }

    /** @return array<string, Fakultas> keyed by singkatan */
    private function fakultas(): array
    {
        $data = [
            'FSH' => 'Fakultas Syariah dan Hukum',
            'FTK' => 'Fakultas Tarbiyah dan Keguruan',
            'FUF' => 'Fakultas Ushuluddin dan Filsafat',
            'FDK' => 'Fakultas Dakwah dan Komunikasi',
            'FEBI' => 'Fakultas Ekonomi dan Bisnis Islam',
            'FAH' => 'Fakultas Adab dan Humaniora',
            'FST' => 'Fakultas Sains dan Teknologi',
            'FPSI' => 'Fakultas Psikologi',
            'FIKES' => 'Fakultas Ilmu Kesehatan',
        ];

        $hasil = [];
        foreach ($data as $singkatan => $nama) {
            $hasil[$singkatan] = Fakultas::updateOrCreate(
                ['slug' => Str::slug($nama)],
                ['nama' => $nama, 'singkatan' => $singkatan],
            );
        }

        return $hasil;
    }

    /** @return array<string, Komisi> keyed by singkatan */
    private function komisi(): array
    {
        $data = [
            ['A', 'Komisi A', 'Hukum & Regulasi', 'Menyusun dan mengkaji rancangan peraturan, menjaga keselarasan produk hukum mahasiswa, serta menangani sengketa aturan organisasi.'],
            ['B', 'Komisi B', 'Pengawasan', 'Mengawasi pelaksanaan program kerja dan penggunaan anggaran eksekutif mahasiswa, lalu melaporkan hasilnya secara terbuka.'],
            ['C', 'Komisi C', 'Aspirasi & Advokasi', 'Menampung, mengkaji, dan mengawal aspirasi mahasiswa sampai ada tindak lanjut dari pihak terkait.'],
        ];

        $hasil = [];
        foreach ($data as $i => [$huruf, $nama, $bidang, $deskripsi]) {
            $hasil[$huruf] = Komisi::updateOrCreate(
                ['slug' => Str::slug($nama)],
                ['nama' => "{$nama} ({$bidang})", 'singkatan' => $huruf, 'deskripsi' => $deskripsi, 'urutan' => $i + 1],
            );
        }

        return $hasil;
    }

    /** @return array{0: Periode, 1: Periode} */
    private function periode(ImageService $image): array
    {
        // Periode berjalan dihitung dari tanggal hari ini (Maret–Februari).
        $tahunMulai = now()->month >= 3 ? now()->year : now()->year - 1;

        $lalu = Periode::updateOrCreate(['slug' => ($tahunMulai - 1).'-'.$tahunMulai], [
            'nama' => ($tahunMulai - 1).'/'.$tahunMulai,
            'tema' => 'Menata Fondasi, Merawat Aspirasi',
            'mulai' => ($tahunMulai - 1).'-03-01',
            'selesai' => $tahunMulai.'-02-28',
            'is_aktif' => false,
        ]);

        $aktif = Periode::updateOrCreate(['slug' => $tahunMulai.'-'.($tahunMulai + 1)], [
            'nama' => $tahunMulai.'/'.($tahunMulai + 1),
            'tema' => 'Mendengar, Mengawal, Membuktikan',
            'mulai' => $tahunMulai.'-03-01',
            'selesai' => ($tahunMulai + 1).'-02-28',
            'is_aktif' => true,
            'sambutan_ketua' => "Senat Mahasiswa bukan ruang rapat yang jauh dari kelas. Kami ada untuk memastikan setiap keresahan mahasiswa tercatat, dikaji, dan dijawab — bukan menguap di grup percakapan.\n\n"
                .'Tahun ini kami membuka semua dokumen: peraturan, hasil pengawasan, sampai notulensi sidang. Silakan baca, kritik, dan kawal. Kepercayaan dibangun dari keterbukaan.',
            'foto_bersama_caption' => "Pengurus Senat Mahasiswa periode {$tahunMulai}/".($tahunMulai + 1).' seusai pelantikan.',
        ]);

        if (! $aktif->foto_bersama_path && ($foto = $this->cariFile('foto-bersama'))) {
            $aktif->update(['foto_bersama_path' => $image->simpanSebagaiWebp($foto, 'periode', lebarMaks: 2400)]);
        }

        return [$lalu, $aktif];
    }

    private function pengurusAktif(Periode $periode, array $komisi, array $fakultas, ImageService $image): void
    {
        $pimpinan = [
            [JabatanAnggota::Ketua, 'Muhammad Rizky Ramadhan', 'FSH', 'Hukum Tata Negara', 2023,
                'Percaya bahwa aturan kampus harus bisa dibaca dan dipahami semua mahasiswa, bukan hanya pengurus.'],
            [JabatanAnggota::WakilKetua, 'Nurul Aisyah Putri', 'FDK', 'Komunikasi dan Penyiaran Islam', 2023,
                'Menjembatani SEMA dengan mahasiswa lewat komunikasi yang jujur dan mudah diakses.'],
            [JabatanAnggota::Sekretaris, 'Ahmad Fauzan Hakim', 'FTK', 'Pendidikan Agama Islam', 2024,
                'Menjaga arsip dan notulensi tetap rapi, lengkap, dan terbuka untuk publik.'],
            [JabatanAnggota::Bendahara, 'Siti Khadijah Rahmawati', 'FEBI', 'Akuntansi Syariah', 2024,
                'Mengelola anggaran SEMA dengan laporan yang bisa diperiksa siapa saja.'],
        ];

        foreach ($pimpinan as $i => [$jabatan, $nama, $fak, $prodi, $angkatan, $bio]) {
            $anggota = $this->anggota($nama, $fakultas[$fak], $prodi, $angkatan, $bio, $image);
            $this->jabat($anggota, $periode, null, $jabatan, $i);
        }

        $perKomisi = [
            'A' => [
                ['Fikri Haikal Abdullah', 'FSH', 'Hukum Keluarga Islam', 2023],
                ['Zahra Amalia Putri', 'FSH', 'Hukum Ekonomi Syariah', 2024],
                ['Rafi Alfarizi', 'FUF', 'Aqidah dan Filsafat Islam', 2024],
                ['Dinda Maharani', 'FAH', 'Sejarah Peradaban Islam', 2023],
                ['Ilham Maulana Yusuf', 'FST', 'Sistem Informasi', 2024],
                ['Salsabila Nur Fadhilah', 'FTK', 'Tadris Bahasa Inggris', 2025],
            ],
            'B' => [
                ['Annisa Fitriani', 'FEBI', 'Ekonomi Syariah', 2023],
                ['Bagas Pratama', 'FEBI', 'Manajemen Keuangan Syariah', 2024],
                ['Hafiz Akbar Nugraha', 'FST', 'Teknik Informatika', 2023],
                ['Putri Wulandari', 'FPSI', 'Psikologi', 2024],
                ['Yusuf Habibi', 'FSH', 'Hukum Tata Negara', 2025],
                ['Laila Rahmah', 'FIKES', 'Kesehatan Masyarakat', 2024],
            ],
            'C' => [
                ['Daffa Nur Iskandar', 'FPSI', 'Psikologi', 2023],
                ['Aulia Rahma Sari', 'FDK', 'Bimbingan dan Konseling Islam', 2024],
                ['Naufal Hidayat', 'FTK', 'Pendidikan Matematika', 2024],
                ['Intan Permatasari', 'FIKES', 'Farmasi', 2023],
                ['Rizal Firmansyah', 'FAH', 'Bahasa dan Sastra Arab', 2025],
                ['Khairunnisa Az-Zahra', 'FUF', 'Ilmu Al-Qur\'an dan Tafsir', 2024],
            ],
        ];

        foreach ($perKomisi as $huruf => $daftar) {
            foreach ($daftar as $i => [$nama, $fak, $prodi, $angkatan]) {
                $jabatan = match ($i) {
                    0 => JabatanAnggota::KetuaKomisi,
                    1 => JabatanAnggota::SekretarisKomisi,
                    default => JabatanAnggota::Anggota,
                };

                $anggota = $this->anggota($nama, $fakultas[$fak], $prodi, $angkatan, null, $image);
                $this->jabat($anggota, $periode, $komisi[$huruf], $jabatan, $i);
            }
        }
    }

    /** Periode lalu: beberapa pengurus lama + yang kini naik jabatan. */
    private function pengurusLalu(Periode $periode, array $komisi, array $fakultas): void
    {
        $data = [
            [JabatanAnggota::Ketua, 'Abdul Ghani Prasetyo', 'FSH', null],
            [JabatanAnggota::WakilKetua, 'Rahmi Kurniasih', 'FEBI', null],
            [JabatanAnggota::KetuaKomisi, 'Muhammad Rizky Ramadhan', 'FSH', 'A'],
            [JabatanAnggota::Anggota, 'Nurul Aisyah Putri', 'FDK', 'C'],
            [JabatanAnggota::Anggota, 'Annisa Fitriani', 'FEBI', 'B'],
        ];

        foreach ($data as $i => [$jabatan, $nama, $fak, $huruf]) {
            $anggota = Anggota::firstOrCreate(['slug' => Str::slug($nama)], [
                'nama' => $nama,
                'fakultas_id' => $fakultas[$fak]->id,
                'angkatan' => now()->year - 4,
            ]);

            $this->jabat($anggota, $periode, $huruf ? $komisi[$huruf] : null, $jabatan, $i);
        }
    }

    private function anggota(string $nama, Fakultas $fakultas, string $prodi, int $angkatan, ?string $bio, ImageService $image): Anggota
    {
        $slug = Str::slug($nama);

        $anggota = Anggota::updateOrCreate(['slug' => $slug], [
            'nama' => $nama,
            'fakultas_id' => $fakultas->id,
            'prodi' => $prodi,
            'angkatan' => $angkatan,
            'bio' => $bio,
        ]);

        if (! $anggota->foto_path && ($foto = $this->cariFile("anggota/{$slug}"))) {
            $anggota->update(['foto_path' => $image->simpanSebagaiWebp($foto, 'anggota', lebarMaks: 800)]);
        }

        return $anggota;
    }

    private function jabat(Anggota $anggota, Periode $periode, ?Komisi $komisi, JabatanAnggota $jabatan, int $urutan): void
    {
        Keanggotaan::updateOrCreate(
            ['anggota_id' => $anggota->id, 'periode_id' => $periode->id],
            ['komisi_id' => $komisi?->id, 'jabatan' => $jabatan, 'urutan' => $urutan],
        );
    }

    private function cariFile(string $nama): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $path = self::ASSETS."/{$nama}.{$ext}";
            if (File::exists($path)) {
                return $path;
            }
        }

        return null;
    }
}
