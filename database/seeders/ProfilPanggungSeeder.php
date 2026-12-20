<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Isi "panggung" pengurus (kutipan, isu fokus, fakta unik, akun sosial)
 * untuk data contoh. Di produksi diisi sendiri lewat admin.
 */
class ProfilPanggungSeeder extends Seeder
{
    private const KHUSUS = [
        'muhammad-rizky-ramadhan' => ['Aturan yang baik itu aturan yang bisa dibaca anak semester satu.', ['Transparansi', 'Regulasi', 'Pemira'], 'Hafal tata tertib sidang di luar kepala, tapi selalu lupa taruh kunci motor.'],
        'nurul-aisyah-putri' => ['Suara mahasiswa nggak boleh berhenti di grup WhatsApp.', ['Komunikasi publik', 'Aspirasi', 'Kesehatan mental'], 'Pernah jadi penyiar radio kampus tiga tahun.'],
        'ahmad-fauzan-hakim' => ['Kalau nggak tercatat, berarti nggak pernah terjadi.', ['Arsip', 'Notulensi', 'Keterbukaan dokumen'], 'Punya koleksi 40 buku catatan sejak SMP.'],
        'siti-khadijah-rahmawati' => ['Uang organisasi itu amanah, laporannya harus bisa dicek siapa saja.', ['Anggaran', 'LPJ', 'UKT'], 'Bisa menghitung pajak sambil makan seblak level 5.'],
        'fikri-haikal-abdullah' => ['Debat boleh panas, keputusan harus tetap adil.', ['Legislasi', 'Kode etik', 'AD/ART'], 'Juara lomba debat hukum tingkat nasional.'],
        'annisa-fitriani' => ['Program kerja itu janji. Kami yang menagihnya.', ['Pengawasan BEM', 'Anggaran', 'Evaluasi proker'], 'Suka bikin spreadsheet untuk segala hal, termasuk daftar jajan.'],
        'daffa-nur-iskandar' => ['Setiap keluhan punya cerita, tugas kami memastikan ada ujungnya.', ['Advokasi', 'Fasilitas kampus', 'Layanan akademik'], 'Relawan konseling sebaya sejak semester dua.'],
    ];

    private const KUTIPAN = [
        'Kampus yang baik dibangun dari kritik yang didengar.',
        'Datang untuk mendengar, bertahan untuk mengawal.',
        'Kecil-kecil asal konsisten, lama-lama jadi kebijakan.',
        'Nggak ada aspirasi yang terlalu receh untuk diperjuangkan.',
        'Belajar organisasi itu belajar sabar dan teliti.',
        'Kita semua mahasiswa dulu, pengurus kemudian.',
        'Transparan itu bukan pilihan, itu kewajiban.',
    ];

    private const FOKUS = [
        ['Fasilitas kampus', 'Aksesibilitas'], ['UKT', 'Beasiswa'], ['Layanan akademik', 'KRS'], ['Lingkungan', 'Kampus hijau'],
        ['Kesehatan mental', 'Konseling'], ['Digitalisasi', 'Sistem informasi'], ['Kegiatan UKM', 'Pendanaan ormawa'], ['Perlindungan pelapor', 'Kampus aman'],
    ];

    private const FAKTA = [
        'Bisa menyelesaikan rubik dalam 40 detik.', 'Penggemar berat kopi tubruk.', 'Pernah mendaki Gunung Latimojong.',
        'Hafal 5 juz Al-Qur\'an.', 'Main futsal tiap Jumat sore.', 'Suka nulis puisi di notes HP.', 'Barista paruh waktu di kafe dekat kampus.',
        'Kucingnya ada empat, semua bernama makanan.', 'Pernah ikut pertukaran pelajar ke Malaysia.',
    ];

    public function run(): void
    {
        foreach (Anggota::query()->whereHas('keanggotaan')->get() as $i => $a) {
            [$kutipan, $fokus, $fakta] = self::KHUSUS[$a->slug] ?? [
                self::KUTIPAN[$i % count(self::KUTIPAN)],
                self::FOKUS[$i % count(self::FOKUS)],
                self::FAKTA[$i % count(self::FAKTA)],
            ];

            $a->update([
                'kutipan' => $a->kutipan ?? $kutipan,
                'fokus' => $a->fokus ?? $fokus,
                'fakta_unik' => $a->fakta_unik ?? $fakta,
                'instagram' => $a->instagram ?? Str::of($a->nama)->lower()->replace(' ', '.')->limit(24, '')->toString(),
                'bio' => $a->bio ?? 'Mahasiswa '.($a->prodi ?? 'aktif').' yang tertarik pada isu '.implode(' dan ', array_map(fn ($f) => Str::lcfirst($f), $fokus)).'.',
            ]);
        }
    }
}
