<?php

namespace Database\Seeders;

use App\Enums\JenisRegulasi;
use App\Enums\JenisSidang;
use App\Enums\StatusRegulasi;
use App\Enums\StatusSidang;
use App\Models\Komisi;
use App\Models\Periode;
use App\Models\Regulasi;
use App\Models\Sidang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SidangRegulasiSeeder extends Seeder
{
    public function run(): void
    {
        $periode = Periode::berjalan();
        $komisi = Komisi::all()->keyBy('singkatan');

        $sidangSelesai = $this->sidang($periode, $komisi);
        $this->regulasi($komisi, $sidangSelesai);
    }

    /** @return Collection<int, Sidang> sidang yang sudah selesai */
    private function sidang(Periode $periode, $komisi)
    {
        // [hari dari sekarang, jenis, judul, komisi, lokasi]
        $data = [
            [-150, JenisSidang::Umum, 'Sidang Umum Pembukaan Periode dan Pengesahan GBHK', null, 'Auditorium Utama'],
            [-128, JenisSidang::Pleno, 'Sidang Pleno I: Penetapan Badan Kehormatan', null, 'Ruang Sidang SEMA'],
            [-110, JenisSidang::RapatKomisi, 'Rapat Komisi C: Kajian Aspirasi Transparansi UKT', 'C', 'Ruang Sidang SEMA'],
            [-95, JenisSidang::Rdp, 'Rapat Dengar Pendapat bersama Biro Umum tentang Transportasi Kampus', null, 'Aula Rektorat'],
            [-74, JenisSidang::Pleno, 'Sidang Pleno II: Pengesahan Peraturan Tata Tertib Sidang Umum', null, 'Ruang Sidang SEMA'],
            [-52, JenisSidang::RapatKomisi, 'Rapat Komisi B: Evaluasi Program Kerja BEM Semester Ganjil', 'B', 'Gedung Student Center Lt. 2'],
            [-30, JenisSidang::Pleno, 'Sidang Pleno III: Penetapan Hasil Pengawasan BEM', null, 'Ruang Sidang SEMA'],
            [-12, JenisSidang::Rdp, 'Rapat Dengar Pendapat bersama Bagian Akademik tentang Input Nilai', null, 'Aula Rektorat'],
            // Mendatang
            [3, JenisSidang::Rdp, 'Rapat Dengar Pendapat bersama BEM: Laporan Tengah Periode', null, 'Aula Rektorat'],
            [9, JenisSidang::RapatKomisi, 'Rapat Komisi A: Pembahasan Rancangan Peraturan Pemira', 'A', 'Ruang Sidang SEMA'],
            [15, JenisSidang::Pleno, 'Sidang Pleno IV: Pengesahan Peraturan Pemilihan Raya Mahasiswa', null, 'Auditorium Utama'],
        ];

        $selesai = collect();

        foreach ($data as [$hari, $jenis, $judul, $huruf, $lokasi]) {
            $mulai = now()->addDays($hari)->setTime($hari < 0 ? 9 : 13, 0);
            if ($mulai->isWeekend()) {
                // Sidang digelar di hari kerja.
                $mulai = $hari < 0 ? $mulai->previousWeekday() : $mulai->nextWeekday();
                $mulai->setTime($hari < 0 ? 9 : 13, 0);
            }
            $lewat = $hari < 0;

            $sidang = Sidang::updateOrCreate(['slug' => Str::slug($judul)], [
                'judul' => $judul,
                'jenis' => $jenis,
                'periode_id' => $periode->id,
                'komisi_id' => $huruf ? $komisi[$huruf]->id : null,
                'mulai_at' => $mulai,
                'selesai_at' => $mulai->copy()->addHours(3),
                'lokasi' => $lokasi,
                'agenda' => 'Pembukaan, pembacaan agenda, pembahasan, pengambilan keputusan, dan penutup.',
                'status' => $lewat ? StatusSidang::Selesai : StatusSidang::Dijadwalkan,
                'published_at' => $lewat ? $mulai->copy()->subDays(5) : now()->subDay(),
            ]);

            if ($lewat && $jenis === JenisSidang::Pleno) {
                $selesai->push($sidang);
            }
        }

        return $selesai;
    }

    private function regulasi($komisi, $sidangPleno): void
    {
        $data = require database_path('data/regulasi.php');
        $nomorPerJenis = [];
        $romawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

        foreach ($data as $i => $item) {
            $jenis = JenisRegulasi::from($item['jenis']);
            $status = StatusRegulasi::from($item['status']);
            $belumDitetapkan = in_array($status, [StatusRegulasi::Draf, StatusRegulasi::Pembahasan], true);

            // Yang dicabut/diubah ditetapkan periode lalu; sisanya tersebar di periode ini.
            $tanggal = match (true) {
                $belumDitetapkan => null,
                in_array($status, [StatusRegulasi::Dicabut, StatusRegulasi::Diubah], true) => now()->subMonths(14 + $i),
                default => now()->subDays(140 - $i * 11),
            };

            $nomor = null;
            if ($tanggal) {
                $kunci = $jenis->value.$tanggal->year;
                $nomorPerJenis[$kunci] = ($nomorPerJenis[$kunci] ?? 0) + 1;
                $nomor = sprintf('%02d/%s/SEMA/%s/%d', $nomorPerJenis[$kunci], $jenis->kode(), $romawi[$tanggal->month - 1], $tanggal->year);
            }

            $judul = $jenis->label().' Senat Mahasiswa tentang '.$item['judul'];

            Regulasi::updateOrCreate(['slug' => Str::slug($judul)], [
                'jenis' => $jenis,
                'nomor' => $nomor,
                'tahun' => ($tanggal ?? now())->year,
                'judul' => $judul,
                'ringkasan' => $item['ringkasan'],
                'status' => $status,
                'tanggal_ditetapkan' => $tanggal,
                'komisi_id' => $komisi[$item['komisi']]->id,
                'sidang_id' => $tanggal ? $sidangPleno->random()?->id : null,
                // Draf tidak dipublikasikan; "dalam pembahasan" tampil agar publik bisa ikut mengawal.
                'published_at' => $status === StatusRegulasi::Draf ? null : ($tanggal ?? now()->subDays(6)),
            ]);
        }
    }
}
