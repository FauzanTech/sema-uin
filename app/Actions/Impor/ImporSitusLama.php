<?php

namespace App\Actions\Impor;

use App\Actions\Regulasi\UnggahVersiRegulasi;
use App\Enums\JabatanAnggota;
use App\Enums\StatusAspirasi;
use App\Enums\StatusBerita;
use App\Enums\StatusOpini;
use App\Enums\StatusRegulasi;
use App\Enums\TipeTanggapan;
use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\AspirasiRiwayatStatus;
use App\Models\AspirasiTanggapan;
use App\Models\Berita;
use App\Models\Fakultas;
use App\Models\Halaman;
use App\Models\KategoriAspirasi;
use App\Models\Keanggotaan;
use App\Models\Komisi;
use App\Models\Opini;
use App\Models\Periode;
use App\Models\Regulasi;
use App\Services\ImageService;
use App\Services\KodeTiketGenerator;
use Closure;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Memindahkan isi situs WordPress lama (semafsh-uinam.com) ke situs ini.
 *
 * Teks berasal dari snapshot di database/data/situs-lama. Foto dan PDF diunduh
 * dari situs lama lalu disimpan di cache storage/app/private/impor, sehingga
 * impor ulang tidak bergantung pada situs lama.
 *
 * Aman dijalankan berulang: data yang sudah ada tidak ditimpa (suntingan admin
 * tetap utuh); hanya data atau berkas yang belum ada yang dilengkapi.
 */
class ImporSitusLama
{
    public const BAGIAN = ['organisasi', 'aspirasi', 'dokumen', 'berita', 'opini'];

    private const UNGGAHAN = 'https://semafsh-uinam.com/wp-content/uploads/';

    private bool $denganBerkas = true;

    private Closure $catat;

    /** @var list<string> */
    public array $gagal = [];

    public function __construct(
        private ImageService $gambar,
        private UnggahVersiRegulasi $unggah,
        private KodeTiketGenerator $kode,
    ) {
        $this->catat = fn (string $pesan) => null;
    }

    /** @param list<string> $bagian */
    public function handle(array $bagian = self::BAGIAN, bool $denganBerkas = true, ?Closure $catat = null): void
    {
        $this->denganBerkas = $denganBerkas;
        $this->catat = $catat ?? $this->catat;

        foreach (self::BAGIAN as $b) {
            if (in_array($b, $bagian, true)) {
                $this->{$b}();
                ($this->catat)(ucfirst($b).' selesai.');
            }
        }
    }

    private function organisasi(): void
    {
        $data = require database_path('data/situs-lama/organisasi.php');

        foreach ($data['prodi'] as $singkatan => $nama) {
            Fakultas::firstOrCreate(['slug' => Str::slug($nama)], ['nama' => $nama, 'singkatan' => $singkatan]);
        }

        $komisi = [];
        foreach ($data['komisi'] as $i => $k) {
            $komisi[$k['singkatan']] = Komisi::firstOrCreate(['slug' => Str::slug($k['nama'])], $k + ['urutan' => $i + 1]);
        }

        foreach ($data['kategori_aspirasi'] as $nama => $singkatan) {
            KategoriAspirasi::firstOrCreate(['slug' => Str::slug($nama)], ['nama' => $nama, 'komisi_default_id' => $komisi[$singkatan]->id]);
        }

        Halaman::firstOrCreate(['slug' => 'tentang'], $data['tentang']);
        $periode = Periode::firstOrCreate(['slug' => $data['periode']['slug']], $data['periode']);

        $this->unduhSemua([$data['foto_bersama'], ...array_filter(array_column($data['pengurus'], 3))]);

        if (! $periode->foto_bersama_path && ($path = $this->webp($data['foto_bersama'], 'periode', 1600))) {
            $periode->update(['foto_bersama_path' => $path]);
        }

        foreach ($data['pengurus'] as $i => [$nama, $jabatan, $singkatan, $foto]) {
            $anggota = Anggota::firstOrCreate(['slug' => Str::slug($nama)], ['nama' => $nama]);

            if (! $anggota->foto_path && $foto && ($path = $this->webp($foto, 'anggota', 900))) {
                $anggota->update(['foto_path' => $path]);
            }

            Keanggotaan::firstOrCreate(
                ['anggota_id' => $anggota->id, 'periode_id' => $periode->id],
                ['jabatan' => JabatanAnggota::from($jabatan), 'komisi_id' => $singkatan ? $komisi[$singkatan]->id : null, 'urutan' => $i],
            );
        }
    }

    /**
     * Isi Bank Aspirasi. Nama pengirim di situs lama sengaja TIDAK dibawa.
     * Hanya yang sudah ditanggapi yang tampil publik; sisanya masuk antrean admin.
     */
    private function aspirasi(): void
    {
        foreach (require database_path('data/situs-lama/aspirasi.php') as $a) {
            if (Aspirasi::withTrashed()->where('judul', $a['judul'])->exists()) {
                continue;
            }

            $kategori = KategoriAspirasi::query()->where('slug', $a['kategori'])->firstOrFail();
            $waktu = Carbon::parse($a['masuk']);
            $status = $a['tanggapan'] ? StatusAspirasi::Ditindaklanjuti : StatusAspirasi::Diterima;

            $aspirasi = new Aspirasi([
                'kode_tiket' => $this->kode->buat(),
                'public_id' => (string) Str::ulid(),
                'kategori_id' => $kategori->id,
                'komisi_id' => $kategori->komisi_default_id,
                'judul' => $a['judul'],
                'isi' => $a['isi'],
                'is_anonim' => true,
                'status' => $status,
                'is_publik' => (bool) $a['tanggapan'],
                'ringkasan_publik' => $a['ringkasan'],
                'status_changed_at' => $waktu,
            ]);
            $aspirasi->created_at = $waktu;
            $aspirasi->save();

            AspirasiRiwayatStatus::create([
                'aspirasi_id' => $aspirasi->id, 'status_ke' => StatusAspirasi::Diterima,
                'keterangan_publik' => 'Aspirasi diterima lewat situs SEMA-FSH sebelumnya.', 'created_at' => $waktu,
            ]);

            if ($a['tanggapan']) {
                AspirasiRiwayatStatus::create([
                    'aspirasi_id' => $aspirasi->id, 'status_dari' => StatusAspirasi::Diterima, 'status_ke' => $status,
                    'keterangan_publik' => 'Aspirasi ditanggapi SEMA-FSH.', 'created_at' => $waktu->copy()->addMinute(),
                ]);
                AspirasiTanggapan::create(['aspirasi_id' => $aspirasi->id, 'tipe' => TipeTanggapan::Publik, 'isi' => $a['tanggapan']]);
            }
        }
    }

    private function dokumen(): void
    {
        $semua = $this->baca('dokumen');
        $this->unduhSemua(array_column($semua, 'berkas'));

        foreach ($semua as $d) {
            $regulasi = Regulasi::withTrashed()->firstOrNew(['slug' => $d['slug']]);

            if (! $regulasi->exists) {
                $regulasi->fill([
                    'jenis' => $d['jenis'], 'nomor' => $d['nomor'], 'penerbit' => $d['penerbit'], 'tahun' => $d['tahun'],
                    'judul' => $d['judul'], 'status' => StatusRegulasi::Berlaku, 'published_at' => Carbon::parse($d['terbit']),
                ]);
                $regulasi->jumlah_unduh = $d['unduh'];
                $regulasi->save();
            }

            if ($regulasi->versi()->doesntExist() && ($sumber = $this->berkas($d['berkas']))) {
                $path = 'regulasi/'.Str::ulid()->toBase32().'.pdf';
                Storage::disk('dokumen')->put($path, file_get_contents($sumber));

                try {
                    $this->unggah->handle($regulasi, $path, 'Diimpor dari Law & Track situs sebelumnya.');
                } catch (RuntimeException $e) {
                    $this->gagal[] = $d['berkas'].' ('.$e->getMessage().')';
                }
            }
        }
    }

    private function berita(): void
    {
        $this->artikel(Berita::class, 'berita', 'cover_path', fn (array $b) => [
            'kategori' => $b['kategori'], 'status' => StatusBerita::Terbit,
        ]);
    }

    private function opini(): void
    {
        $this->artikel(Opini::class, 'opini', 'foto_path', fn (array $o) => [
            'penulis' => $o['penulis'] ?: 'Redaksi SEMA-FSH', 'keterangan_penulis' => $o['keterangan'] ?: null,
            'kategori' => $o['kategori'], 'status' => StatusOpini::Terbit,
        ]);
    }

    /** @param class-string<Berita|Opini> $model */
    private function artikel(string $model, string $folder, string $kolomGambar, Closure $tambahan): void
    {
        $semua = $this->baca($folder);
        $this->unduhSemua(array_column($semua, 'gambar'));

        foreach ($semua as $a) {
            $artikel = $model::withTrashed()->firstOrNew(['slug' => $a['slug']]);

            if (! $artikel->exists) {
                $artikel->fill([
                    'judul' => $a['judul'], 'ringkasan' => $this->ringkasan($a), 'isi' => $a['isi'],
                    'published_at' => Carbon::parse($a['terbit']),
                ] + $tambahan($a));
            }

            if (! $artikel->{$kolomGambar} && $a['gambar'] && ($path = $this->webp($a['gambar'], $folder, $folder === 'opini' ? 1000 : 1600))) {
                $artikel->{$kolomGambar} = $path;
            }

            $artikel->save();
        }
    }

    /** Kutipan otomatis WordPress (awal tulisan) dibuang; situs memotong sendiri dari isi. */
    private function ringkasan(array $a): ?string
    {
        $polos = fn (?string $s) => preg_replace('/[^\pL\pN]+/u', '', html_entity_decode(strip_tags((string) $s)));
        $awal = mb_substr($polos($a['ringkasan']), 0, 60);

        return $awal === '' || str_contains(mb_substr($polos($a['isi']), 0, 400), $awal) ? null : $a['ringkasan'];
    }

    private function baca(string $nama): array
    {
        return json_decode(file_get_contents(database_path("data/situs-lama/{$nama}.json")), true, flags: JSON_THROW_ON_ERROR);
    }

    private function webp(string $url, string $folder, int $lebar): ?string
    {
        if (! $sumber = $this->berkas($url)) {
            return null;
        }

        try {
            return $this->gambar->simpanSebagaiWebp($sumber, $folder, lebarMaks: $lebar, kualitas: 80);
        } catch (RuntimeException $e) {
            $this->gagal[] = $url.' ('.$e->getMessage().')';

            return null;
        }
    }

    private function berkas(string $url): ?string
    {
        $disk = Storage::disk('local');

        return $this->denganBerkas && $disk->exists($this->kunci($url)) ? $disk->path($this->kunci($url)) : null;
    }

    private function kunci(string $url): string
    {
        return 'impor/'.sha1($this->lengkap($url)).'.'.Str::lower(pathinfo($url, PATHINFO_EXTENSION));
    }

    private function lengkap(string $url): string
    {
        return str_starts_with($url, 'https://') ? $url : self::UNGGAHAN.$url;
    }

    /** Mengunduh berkas yang belum ada di cache, enam sekaligus. */
    private function unduhSemua(array $daftar): void
    {
        if (! $this->denganBerkas) {
            return;
        }

        $disk = Storage::disk('local');
        $perlu = collect($daftar)->filter()->unique()->reject(fn (string $u) => $disk->exists($this->kunci($u)))->values();

        foreach ($perlu->chunk(6) as $potongan) {
            $hasil = Http::pool(fn (Pool $pool) => $potongan->map(
                fn (string $u) => $pool->as($u)->timeout(60)->get($this->lengkap($u))
            )->all());

            foreach ($potongan as $u) {
                $r = $hasil[$u];

                // Server lama kadang menolak unduhan bersamaan: ulangi satu per satu.
                if ($r instanceof \Throwable || ! $r->successful()) {
                    $r = rescue(fn () => Http::timeout(60)->retry(3, 1500, throw: false)->get($this->lengkap($u)), report: false);
                }

                if (! $r?->successful()) {
                    $this->gagal[] = $u;

                    continue;
                }

                $disk->put($this->kunci($u), $r->body());
            }
        }
    }
}
