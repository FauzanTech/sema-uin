<?php

namespace Database\Seeders;

use App\Enums\StatusAspirasi;
use App\Models\Aspirasi;
use App\Models\AspirasiRiwayatStatus;
use App\Models\Fakultas;
use App\Models\KategoriAspirasi;
use App\Models\Komisi;
use App\Models\Periode;
use App\Services\KodeTiketGenerator;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AspirasiSeeder extends Seeder
{
    private const KETERANGAN = [
        'diterima' => 'Aspirasi diterima dan diteruskan ke komisi terkait.',
        'dikaji' => 'Komisi sedang mengkaji aspirasi dan menghimpun data pendukung.',
        'ditindaklanjuti' => 'Aspirasi telah disampaikan kepada pihak terkait dan sedang dikawal.',
        'selesai' => 'Tindak lanjut telah terealisasi. Terima kasih telah bersuara.',
        'ditolak' => 'Aspirasi berada di luar kewenangan SEMA dan diarahkan ke unit yang berwenang.',
    ];

    public function run(KodeTiketGenerator $kode): void
    {
        $komisi = Komisi::all()->keyBy('singkatan');
        $kategori = $this->kategori($komisi);
        $fakultas = Fakultas::all();
        $periode = Periode::berjalan();
        $contoh = require database_path('data/aspirasi.php');

        // 1) Contoh kurasi: sebagian besar sudah ditindaklanjuti & tampil publik.
        foreach ($contoh as $i => $item) {
            $status = match (true) {
                $i % 4 === 0 => StatusAspirasi::Selesai,
                $i % 4 === 3 => StatusAspirasi::Dikaji,
                default => StatusAspirasi::Ditindaklanjuti,
            };

            $this->buat($kode, $kategori[$item['kategori']], $fakultas->random(), [
                'judul' => $item['judul'],
                'isi' => $item['isi'],
                'status' => $status,
                'is_publik' => in_array($status, StatusAspirasi::sudahDitindaklanjuti(), true),
                'ringkasan_publik' => in_array($status, StatusAspirasi::sudahDitindaklanjuti(), true) ? $item['ringkasan'] : null,
            ], now()->subDays(20 + $i * 7));
        }

        // 2) Volume realistis untuk statistik (tidak tampil publik).
        $sebaran = [
            [StatusAspirasi::Diterima, 14],
            [StatusAspirasi::Dikaji, 22],
            [StatusAspirasi::Ditindaklanjuti, 30],
            [StatusAspirasi::Selesai, 38],
            [StatusAspirasi::Ditolak, 6],
        ];
        $hariMaks = max(10, (int) $periode->mulai->diffInDays(now()));

        foreach ($sebaran as [$status, $jumlah]) {
            for ($n = 0; $n < $jumlah; $n++) {
                $item = fake()->randomElement($contoh);
                $anonim = fake()->boolean(70);

                $this->buat($kode, $kategori[$item['kategori']], fake()->boolean(85) ? $fakultas->random() : null, [
                    'judul' => $item['judul'],
                    'isi' => $item['isi'],
                    'status' => $status,
                    'is_anonim' => $anonim,
                    'nama_pengirim' => $anonim ? null : fake('id_ID')->firstName().' '.fake('id_ID')->lastName(),
                    'email_pengirim' => $anonim ? null : fake()->unique()->safeEmail(),
                    'nim_pengirim' => $anonim ? null : (string) fake()->numerify('2#0#######'),
                ], now()->subDays(fake()->numberBetween(1, $hariMaks)));
            }
        }
    }

    /** @return array<string, KategoriAspirasi> keyed by slug */
    private function kategori($komisi): array
    {
        $data = [
            ['akademik', 'Akademik', 'C'],
            ['fasilitas', 'Fasilitas', 'C'],
            ['ukt-keuangan', 'UKT & Keuangan', 'B'],
            ['kemahasiswaan', 'Kemahasiswaan', 'B'],
            ['layanan', 'Layanan', 'C'],
            ['lainnya', 'Lainnya', 'C'],
        ];

        $hasil = [];
        foreach ($data as [$slug, $nama, $huruf]) {
            $hasil[$slug] = KategoriAspirasi::updateOrCreate(['slug' => $slug], [
                'nama' => $nama,
                'komisi_default_id' => $komisi[$huruf]->id,
                'is_aktif' => true,
            ]);
        }

        return $hasil;
    }

    private function buat(KodeTiketGenerator $kode, KategoriAspirasi $kategori, ?Fakultas $fakultas, array $atribut, CarbonInterface $masuk): void
    {
        $status = $atribut['status'];

        $aspirasi = new Aspirasi(array_merge([
            'kode_tiket' => $kode->buat(),
            'public_id' => (string) Str::ulid($masuk),
            'kategori_id' => $kategori->id,
            'fakultas_id' => $fakultas?->id,
            'komisi_id' => $kategori->komisi_default_id,
            'is_anonim' => true,
            'is_publik' => false,
        ], $atribut));
        $aspirasi->created_at = $masuk;
        $aspirasi->updated_at = $masuk;
        $aspirasi->save();

        // Riwayat status berurutan dari "diterima" sampai status akhir.
        $alur = $status === StatusAspirasi::Ditolak
            ? [StatusAspirasi::Diterima, StatusAspirasi::Dikaji, StatusAspirasi::Ditolak]
            : array_slice(StatusAspirasi::alur(), 0, array_search($status, StatusAspirasi::alur(), true) + 1);

        $waktu = $masuk->copy();
        $sebelumnya = null;

        foreach ($alur as $langkah) {
            AspirasiRiwayatStatus::create([
                'aspirasi_id' => $aspirasi->id,
                'status_dari' => $sebelumnya,
                'status_ke' => $langkah,
                'keterangan_publik' => self::KETERANGAN[$langkah->value],
                'created_at' => $waktu,
            ]);

            $sebelumnya = $langkah;
            $waktu = $waktu->copy()->addDays(fake()->numberBetween(2, 6))->min(now());
        }

        $aspirasi->forceFill(['status_changed_at' => $waktu->copy()->subDays(1)->max($masuk)])->saveQuietly();
    }
}
