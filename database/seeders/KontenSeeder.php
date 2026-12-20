<?php

namespace Database\Seeders;

use App\Actions\Regulasi\UnggahVersiRegulasi;
use App\Enums\JenisLaporan;
use App\Enums\JenisRelasiRegulasi;
use App\Enums\JenisSidang;
use App\Enums\KategoriBerita;
use App\Enums\StatusAspirasi;
use App\Enums\StatusBerita;
use App\Enums\StatusPendaftar;
use App\Enums\StatusProker;
use App\Enums\StatusRegulasi;
use App\Enums\StatusSidang;
use App\Enums\TipeTanggapan;
use App\Models\Aspirasi;
use App\Models\AspirasiTanggapan;
use App\Models\Berita;
use App\Models\Fakultas;
use App\Models\Galeri;
use App\Models\GaleriFoto;
use App\Models\Halaman;
use App\Models\Komisi;
use App\Models\LaporanKinerja;
use App\Models\Notulensi;
use App\Models\Pendaftar;
use App\Models\PengawasanProker;
use App\Models\Periode;
use App\Models\Regulasi;
use App\Models\Rekrutmen;
use App\Models\Sidang;
use App\Models\User;
use Database\Seeders\Support\ContohGambar;
use Database\Seeders\Support\ContohPdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Konten publik contoh: halaman Tentang, tugas komisi, PDF regulasi (dengan
 * versi & relasi), notulensi, pengawasan proker, laporan, berita, galeri,
 * dan rekrutmen. Semua teks ditulis realistis dan bisa diganti lewat admin.
 */
class KontenSeeder extends Seeder
{
    public function run(UnggahVersiRegulasi $unggah): void
    {
        $periode = Periode::berjalan();
        $admin = User::query()->first();

        $this->halamanTentang();
        $this->tugasKomisi();
        $this->dokumenRegulasi($unggah, $admin);
        $this->notulensi();
        $this->pengawasan($periode);
        $this->berita($admin);
        $this->galeri();
        $this->rekrutmen($periode);
        $this->tanggapan($admin);
    }

    private function tanggapan(?User $admin): void
    {
        foreach (Aspirasi::query()->publik()->doesntHave('tanggapan')->get(['id', 'status']) as $a) {
            AspirasiTanggapan::create([
                'aspirasi_id' => $a->id, 'user_id' => $admin?->id, 'tipe' => TipeTanggapan::Internal,
                'isi' => 'Sudah dikonfirmasi ke unit terkait via telepon; minta bukti foto tambahan.',
            ]);
            AspirasiTanggapan::create([
                'aspirasi_id' => $a->id, 'user_id' => $admin?->id, 'tipe' => TipeTanggapan::Publik,
                'isi' => $a->status === StatusAspirasi::Selesai
                    ? 'Terima kasih atas aspirasinya. Perbaikan telah dilakukan oleh unit terkait dan sudah kami cek langsung di lapangan.'
                    : 'Aspirasi ini sudah kami sampaikan dalam rapat dengar pendapat. Kami akan memperbarui status setelah ada realisasi.',
            ]);
        }
    }

    private function halamanTentang(): void
    {
        Halaman::updateOrCreate(['slug' => 'tentang'], [
            'judul' => 'Tentang Senat Mahasiswa',
            'ringkasan' => 'Senat Mahasiswa (SEMA) adalah lembaga legislatif mahasiswa tingkat universitas. Kami menyerap aspirasi, menyusun regulasi kemahasiswaan, mengawasi kinerja eksekutif (DEMA/BEM), dan menjadi penyeimbang dalam tata kelola organisasi mahasiswa.',
            'isi' => '<p>Senat Mahasiswa lahir dari kebutuhan akan lembaga yang <strong>memisahkan fungsi pembuat aturan dan pelaksana program</strong> dalam organisasi kemahasiswaan. Sejak awal, SEMA dirancang sebagai ruang musyawarah tempat perwakilan fakultas duduk bersama, menimbang kepentingan mahasiswa, dan mengambil keputusan secara terbuka.</p><p>Dari tahun ke tahun, peran SEMA bergeser dari sekadar forum rapat menjadi lembaga yang menghasilkan produk hukum, mengawal aspirasi hingga ke pimpinan universitas, dan mempublikasikan hasil pengawasannya. Website ini adalah bagian dari komitmen itu: <em>semua dokumen kami bisa dibaca siapa saja</em>.</p>',
            'blok' => [
                'visi' => 'Senat Mahasiswa yang aspiratif, kredibel, dan transparan sebagai rumah bersama suara mahasiswa.',
                'misi' => [
                    'Menghimpun dan mengawal aspirasi mahasiswa melalui kanal yang aman, terukur, dan dapat dilacak.',
                    'Menyusun regulasi kemahasiswaan yang partisipatif, jelas, dan mudah diakses.',
                    'Mengawasi program kerja dan anggaran eksekutif mahasiswa secara objektif dan terbuka.',
                    'Membangun budaya musyawarah yang santun sesuai nilai-nilai keislaman dan kebangsaan.',
                    'Membuka seluruh dokumen publik SEMA sebagai bentuk akuntabilitas kepada mahasiswa.',
                ],
                'fungsi' => [
                    ['judul' => 'Legislasi', 'ikon' => 'timbangan', 'deskripsi' => 'Membahas dan menetapkan peraturan, keputusan, serta ketetapan yang menjadi pedoman organisasi kemahasiswaan.'],
                    ['judul' => 'Pengawasan', 'ikon' => 'mata', 'deskripsi' => 'Memantau pelaksanaan program kerja dan penggunaan anggaran eksekutif, lalu mempublikasikan hasilnya.'],
                    ['judul' => 'Aspirasi & Representasi', 'ikon' => 'megafon', 'deskripsi' => 'Menampung suara mahasiswa dari seluruh fakultas dan mengawalnya sampai ke pengambil keputusan.'],
                ],
                'tugas' => [
                    'Menyusun Garis Besar Haluan Kerja organisasi kemahasiswaan setiap periode.',
                    'Membahas dan menetapkan rancangan peraturan bersama eksekutif mahasiswa.',
                    'Menyelenggarakan Sidang Umum, Sidang Pleno, dan rapat komisi secara berkala.',
                    'Menerima, mengkaji, dan menindaklanjuti aspirasi mahasiswa.',
                    'Menilai laporan pertanggungjawaban eksekutif mahasiswa.',
                ],
                'wewenang' => [
                    'Menetapkan dan mencabut produk hukum organisasi kemahasiswaan.',
                    'Memanggil eksekutif mahasiswa untuk rapat dengar pendapat.',
                    'Memberikan rekomendasi resmi kepada pimpinan universitas.',
                    'Membentuk panitia khusus untuk isu tertentu.',
                    'Menerima atau menolak laporan pertanggungjawaban eksekutif.',
                ],
                'sejarah' => [
                    ['tahun' => '2005', 'judul' => 'Pembentukan Senat Mahasiswa', 'deskripsi' => 'SEMA dibentuk sebagai lembaga legislatif terpisah dari eksekutif mahasiswa.'],
                    ['tahun' => '2014', 'judul' => 'Lahirnya sistem komisi', 'deskripsi' => 'Kerja SEMA dibagi ke dalam komisi hukum, pengawasan, dan aspirasi.'],
                    ['tahun' => '2021', 'judul' => 'Sidang daring pertama', 'deskripsi' => 'Sidang Umum digelar hibrida dan disiarkan langsung untuk mahasiswa.'],
                    ['tahun' => (string) now()->year, 'judul' => 'Keterbukaan dokumen', 'deskripsi' => 'Seluruh regulasi, notulensi, dan hasil pengawasan dipublikasikan di website resmi.'],
                ],
                'filosofi_logo' => [
                    ['elemen' => 'Palu Sidang', 'makna' => 'Melambangkan fungsi legislasi: setiap keputusan diambil melalui musyawarah yang sah dan tercatat.'],
                    ['elemen' => 'Perisai', 'makna' => 'Perlindungan terhadap hak-hak mahasiswa dan jaminan bahwa aspirasi dikawal hingga tuntas.'],
                    ['elemen' => 'Lima Garis', 'makna' => 'Lima nilai dasar: amanah, terbuka, adil, kritis, dan santun.'],
                    ['elemen' => 'Lingkaran', 'makna' => 'Persatuan seluruh fakultas dalam satu rumah legislatif mahasiswa.'],
                ],
                'filosofi_warna' => [
                    ['nama' => 'Hijau Senat', 'hex' => '#0F5132', 'makna' => 'Keteduhan, keislaman, dan kematangan dalam mengambil keputusan.'],
                    ['nama' => 'Emas Palu', 'hex' => '#C9A227', 'makna' => 'Kehormatan amanah dan nilai keputusan yang dijaga.'],
                    ['nama' => 'Kertas Arsip', 'hex' => '#F7F5EF', 'makna' => 'Keterbukaan dokumen: semuanya tercatat dan bisa dibaca.'],
                    ['nama' => 'Tinta Notulen', 'hex' => '#1A1F1C', 'makna' => 'Ketegasan dan kejelasan sikap dalam setiap produk hukum.'],
                ],
            ],
        ]);
    }

    private function tugasKomisi(): void
    {
        $tugas = [
            'A' => ['Menyusun dan mengharmonisasi rancangan peraturan', 'Mengkaji amandemen AD/ART organisasi', 'Menyusun tata tertib sidang', 'Menangani sengketa aturan antarormawa'],
            'B' => ['Mengevaluasi program kerja eksekutif per semester', 'Memeriksa realisasi anggaran organisasi', 'Menyelenggarakan rapat dengar pendapat', 'Menilai laporan pertanggungjawaban'],
            'C' => ['Mengelola Kotak Aspirasi dan pelacakan tiket', 'Mengkaji aspirasi bersama unit kampus terkait', 'Menyusun rekomendasi resmi untuk pimpinan', 'Mempublikasikan hasil tindak lanjut aspirasi'],
        ];

        foreach ($tugas as $huruf => $daftar) {
            Komisi::query()->where('singkatan', $huruf)->update(['tugas' => json_encode($daftar)]);
        }
    }

    private function dokumenRegulasi(UnggahVersiRegulasi $unggah, ?User $admin): void
    {
        foreach (Regulasi::query()->whereNotNull('tanggal_ditetapkan')->get() as $r) {
            if ($r->versi()->exists()) {
                continue;
            }

            $pasal = [
                'Menimbang: bahwa dalam rangka mewujudkan tata kelola organisasi kemahasiswaan yang tertib, terbuka, dan akuntabel, perlu ditetapkan '.Str::lower($r->jenis->label()).' ini.',
                'Mengingat: Anggaran Dasar dan Anggaran Rumah Tangga Organisasi Kemahasiswaan serta Garis Besar Haluan Kerja Senat Mahasiswa.',
                'MEMUTUSKAN',
                'Menetapkan: '.$r->judul.'.',
                'Pasal 1. '.$r->ringkasan,
                'Pasal 2. Ketentuan lebih lanjut mengenai pelaksanaan diatur oleh pimpinan Senat Mahasiswa dengan memperhatikan masukan komisi terkait.',
                'Pasal 3. '.$r->jenis->label().' ini mulai berlaku sejak tanggal ditetapkan.',
                'Ditetapkan pada '.$r->tanggal_ditetapkan->translatedFormat('d F Y').'. Nomor: '.$r->nomor.'.',
                'Pimpinan Sidang Senat Mahasiswa.',
            ];

            $path = 'regulasi/'.Str::ulid()->toBase32().'.pdf';
            Storage::disk('dokumen')->put($path, ContohPdf::buat($r->judul, $pasal));
            $unggah->handle($r, $path, null, $admin);

            // Regulasi yang diubah punya versi kedua.
            if ($r->status === StatusRegulasi::Diubah) {
                $path2 = 'regulasi/'.Str::ulid()->toBase32().'.pdf';
                Storage::disk('dokumen')->put($path2, ContohPdf::buat($r->judul.' (Perubahan)', array_merge($pasal, ['Pasal 4. Pelaporan dapat dilakukan secara daring melalui sistem yang ditetapkan.'])));
                $unggah->handle($r, $path2, 'Perubahan Pasal 4: pelaporan daring.', $admin);
            }
        }

        // Relasi: tata tertib baru mencabut tata tertib lama.
        $baru = Regulasi::query()->where('judul', 'like', '%Tata Tertib Sidang Umum%')->first();
        $lama = Regulasi::query()->where('judul', 'like', '%Tata Tertib Sidang Senat Mahasiswa (Lama)%')->first();
        if ($baru && $lama) {
            $baru->terkait()->syncWithoutDetaching([$lama->id => ['jenis' => JenisRelasiRegulasi::Mencabut->value]]);
        }
    }

    private function notulensi(): void
    {
        foreach (Sidang::query()->where('status', StatusSidang::Selesai)->with('regulasi:id,sidang_id,judul')->get() as $s) {
            $keputusan = $s->regulasi->pluck('judul')->map(fn ($j) => 'Mengesahkan '.$j.'.')->all();
            if ($s->jenis === JenisSidang::Rdp) {
                $keputusan = ['Pihak terkait menyampaikan rencana perbaikan dalam 30 hari.', 'SEMA akan memantau realisasi dan melaporkan hasilnya kepada mahasiswa.'];
            }
            if (! $keputusan) {
                $keputusan = ['Seluruh agenda dibahas dan disepakati secara musyawarah mufakat.'];
            }

            Notulensi::updateOrCreate(['sidang_id' => $s->id], [
                'isi' => '<h3>Jalannya sidang</h3><p>Sidang dibuka oleh pimpinan sidang setelah kuorum terpenuhi. Agenda dibacakan dan disetujui tanpa perubahan.</p><h3>Pokok pembahasan</h3><ul><li>Pemaparan materi oleh komisi pengusul.</li><li>Tanggapan dan masukan dari anggota serta peninjau.</li><li>Perumusan keputusan.</li></ul><p>Sidang ditutup dengan pembacaan hasil keputusan dan doa.</p>',
                'ringkasan_keputusan' => implode("\n", $keputusan),
                'hadir' => fake()->numberBetween(17, 22),
                'total_anggota' => 22,
                'disahkan_at' => $s->mulai_at->copy()->addDays(3),
                'published_at' => $s->mulai_at->copy()->addDays(4)->min(now()),
            ]);
        }
    }

    private function pengawasan(Periode $periode): void
    {
        if (PengawasanProker::query()->where('periode_id', $periode->id)->exists()) {
            return;
        }

        $laporan = [];
        foreach ([
            [JenisLaporan::PengawasanBem, 'Laporan Pengawasan Program Kerja BEM Semester Ganjil', 1, 'Evaluasi 24 program kerja BEM berdasarkan kesesuaian jadwal, anggaran, dan dampak bagi mahasiswa.'],
            [JenisLaporan::KinerjaSema, 'Laporan Kinerja Senat Mahasiswa Tengah Periode', 1, 'Capaian legislasi, pengawasan, dan penanganan aspirasi selama enam bulan pertama kepengurusan.'],
            [JenisLaporan::Lpj, 'Laporan Pertanggungjawaban Keuangan SEMA Semester Ganjil', 1, 'Rincian penerimaan dan penggunaan anggaran SEMA lengkap dengan bukti pendukung.'],
        ] as [$jenis, $judul, $semester, $ringkasan]) {
            $path = 'laporan/'.Str::ulid()->toBase32().'.pdf';
            Storage::disk('dokumen')->put($path, ContohPdf::buat($judul, [$ringkasan, 'Dokumen ini disusun oleh Senat Mahasiswa sebagai bentuk akuntabilitas kepada seluruh mahasiswa.']));

            $laporan[$jenis->value] = LaporanKinerja::create([
                'periode_id' => $periode->id,
                'jenis' => $jenis,
                'judul' => $judul,
                'slug' => Str::slug($judul.' '.$periode->slug),
                'semester' => $semester,
                'ringkasan' => $ringkasan,
                'file_path' => $path,
                'published_at' => now()->subDays(20),
            ]);
        }

        $proker = [
            ['Kementerian Pendidikan', 'Sekolah Advokasi Mahasiswa', StatusProker::Sesuai, 100, 'Terlaksana tiga angkatan dengan 180 peserta.'],
            ['Kementerian Pendidikan', 'Kelas Menulis Kebijakan', StatusProker::Berjalan, 60, null],
            ['Kementerian Pendidikan', 'Pendampingan Beasiswa', StatusProker::Terlambat, 35, 'Jadwal bergeser karena menunggu data dari biro kemahasiswaan.'],
            ['Kementerian Sosial Politik', 'Diskusi Publik Isu Kampus', StatusProker::Sesuai, 100, null],
            ['Kementerian Sosial Politik', 'Kajian RUU Pendidikan Tinggi', StatusProker::Berjalan, 70, null],
            ['Kementerian Sosial Politik', 'Aksi Bakti Sosial Desa Binaan', StatusProker::TidakTerlaksana, 0, 'Dibatalkan; anggaran dialihkan ke program bantuan bencana.'],
            ['Kementerian Ekonomi Kreatif', 'Bazar UMKM Mahasiswa', StatusProker::Sesuai, 100, 'Melibatkan 42 tenant mahasiswa.'],
            ['Kementerian Ekonomi Kreatif', 'Inkubasi Wirausaha Muda', StatusProker::Terlambat, 40, 'Mentor belum lengkap; SEMA merekomendasikan percepatan.'],
            ['Kementerian Kominfo', 'Podcast Suara Kampus', StatusProker::Berjalan, 55, null],
            ['Kementerian Kominfo', 'Rilis Laporan Kinerja Bulanan', StatusProker::Terlambat, 30, 'Baru terbit dua dari enam edisi.'],
            ['Kementerian Agama', 'Kajian Rutin Ba\'da Zuhur', StatusProker::Sesuai, 100, null],
            ['Kementerian Agama', 'Safari Ramadan', StatusProker::Berjalan, 20, null],
        ];

        foreach ($proker as [$bidang, $nama, $status, $progres, $catatan]) {
            PengawasanProker::create([
                'periode_id' => $periode->id,
                'laporan_kinerja_id' => $laporan[JenisLaporan::PengawasanBem->value]->id,
                'lembaga' => 'BEM Universitas',
                'bidang' => $bidang,
                'nama_program' => $nama,
                'status' => $status,
                'progres' => $progres,
                'catatan_publik' => $catatan,
            ]);
        }
    }

    private function berita(?User $admin): void
    {
        $data = [
            [KategoriBerita::Sidang, 'Sidang Pleno III Tetapkan Hasil Pengawasan Program Kerja BEM', 'Dari 24 program yang diawasi, 15 terlaksana sesuai rencana. SEMA memberi enam rekomendasi perbaikan.', 30],
            [KategoriBerita::SiaranPers, 'SEMA Desak Transparansi Penggunaan Dana UKT', 'Rekomendasi resmi telah diserahkan kepada Wakil Rektor II dan meminta publikasi ringkasan anggaran setiap semester.', 45],
            [KategoriBerita::Pengumuman, 'Kotak Aspirasi Kini Bisa Dilacak dengan Kode Tiket', 'Setiap aspirasi yang masuk mendapat kode unik. Mahasiswa dapat memantau status dari diterima sampai selesai.', 12],
            [KategoriBerita::Kegiatan, 'Rapat Dengar Pendapat: Bus Kampus Tambah Armada Pagi', 'Biro Umum menyanggupi penambahan satu armada pada jam sibuk setelah menerima data keluhan dari SEMA.', 90],
            [KategoriBerita::Opini, 'Mengapa Notulensi Sidang Harus Dibuka untuk Publik', 'Keterbukaan bukan sekadar formalitas. Notulensi yang bisa dibaca semua orang menjaga kualitas keputusan.', 60],
            [KategoriBerita::Kegiatan, 'Pelantikan Pengurus Senat Mahasiswa Periode Baru', 'Sebanyak 22 anggota dari sembilan fakultas resmi dilantik dan langsung menggelar Sidang Umum perdana.', 150],
            [KategoriBerita::Pengumuman, 'Open Recruitment Staf Ahli Komisi Dibuka', 'SEMA membuka kesempatan bagi mahasiswa yang ingin terlibat dalam kajian kebijakan dan advokasi.', 3],
            [KategoriBerita::Sidang, 'Komisi A Mulai Bahas Rancangan Peraturan Pemira', 'Rancangan mencakup pembentukan KPU Mahasiswa, syarat calon, kampanye, dan mekanisme sengketa.', 8],
        ];

        foreach ($data as $i => [$kategori, $judul, $ringkasan, $hari]) {
            Berita::updateOrCreate(['slug' => Str::slug($judul)], [
                'judul' => $judul,
                'kategori' => $kategori,
                'ringkasan' => $ringkasan,
                'isi' => '<p>'.$ringkasan.'</p><p>Ketua Senat Mahasiswa menyampaikan bahwa langkah ini merupakan bagian dari komitmen SEMA untuk bekerja secara terbuka. "Kami ingin setiap mahasiswa bisa melihat apa yang kami kerjakan dan ikut mengawalnya," ujarnya.</p><h3>Langkah selanjutnya</h3><ul><li>Komisi terkait akan memantau tindak lanjut dalam 30 hari ke depan.</li><li>Hasil pemantauan dipublikasikan melalui website dan media sosial resmi.</li><li>Mahasiswa dapat menyampaikan masukan lewat Kotak Aspirasi.</li></ul><blockquote>Kepercayaan dibangun dari keterbukaan.</blockquote><p>Informasi lengkap dapat dibaca pada dokumen resmi di halaman Regulasi dan Sidang.</p>',
                'cover_path' => $i % 3 === 2 ? null : ContohGambar::buat('berita', 100 + $i),
                'cover_alt' => 'Ilustrasi: '.$judul,
                'status' => StatusBerita::Terbit,
                'published_at' => now()->subDays($hari),
                'author_id' => $admin?->id,
            ]);
        }

        Berita::updateOrCreate(['slug' => 'draf-rencana-reses-anggota'], [
            'judul' => 'Draf: Rencana Reses Anggota', 'kategori' => KategoriBerita::Pengumuman,
            'isi' => '<p>Draf internal.</p>', 'status' => StatusBerita::Draf,
        ]);
    }

    private function galeri(): void
    {
        $sidang = Sidang::query()->where('status', StatusSidang::Selesai)->orderByDesc('mulai_at')->limit(4)->get();

        foreach ($sidang as $i => $s) {
            $g = Galeri::updateOrCreate(['slug' => 'dokumentasi-'.$s->slug], [
                'judul' => $s->judul,
                'tanggal' => $s->mulai_at->toDateString(),
                'deskripsi' => 'Dokumentasi '.$s->jenis->label().' di '.$s->lokasi.'.',
                'sidang_id' => $s->id,
                'published_at' => $s->mulai_at->copy()->addDay(),
            ]);

            if ($g->foto()->exists()) {
                continue;
            }

            for ($n = 0; $n < 5; $n++) {
                GaleriFoto::create([
                    'galeri_id' => $g->id,
                    'path' => ContohGambar::buat('galeri', $i * 10 + $n, 1200, $n % 2 ? 1500 : 800),
                    'alt_text' => 'Suasana '.$s->jenis->label().' (ilustrasi '.($n + 1).')',
                    'caption' => $n === 0 ? 'Pimpinan sidang membuka acara.' : null,
                    'urutan' => $n,
                ]);
            }
        }
    }

    private function rekrutmen(Periode $periode): void
    {
        $buka = Rekrutmen::updateOrCreate(['slug' => 'open-recruitment-staf-ahli-komisi-'.$periode->slug], [
            'periode_id' => $periode->id,
            'judul' => 'Open Recruitment Staf Ahli Komisi',
            'ringkasan' => 'Bantu komisi mengkaji regulasi, mengawasi program kerja, dan mengawal aspirasi mahasiswa.',
            'deskripsi' => '<p>Staf ahli bekerja langsung bersama anggota komisi: menyusun kajian, menghadiri rapat dengar pendapat, dan menulis rekomendasi kebijakan.</p><h4>Tahapan seleksi</h4><ol><li>Seleksi berkas</li><li>Wawancara</li><li>Pengumuman dan orientasi</li></ol>',
            'persyaratan' => ['Mahasiswa aktif semester 2–6', 'IPK minimal 3,00', 'Bersedia berkomitmen selama satu periode', 'Melampirkan CV (opsional)'],
            'buka_at' => now()->subDays(3),
            'tutup_at' => now()->addDays(11)->setTime(23, 59),
        ]);

        $fakultas = Fakultas::query()->pluck('id');
        $komisi = Komisi::query()->pluck('id');

        if (! $buka->pendaftar()->exists()) {
            foreach (range(1, 6) as $n) {
                Pendaftar::create([
                    'rekrutmen_id' => $buka->id,
                    'kode' => 'REK-'.Str::upper(Str::random(6)),
                    'nama' => fake('id_ID')->name(),
                    'nim' => (string) fake()->unique()->numerify('2#0#######'),
                    'email' => fake()->unique()->safeEmail(),
                    'no_hp' => '08'.fake()->numerify('##########'),
                    'fakultas_id' => $fakultas->random(),
                    'prodi' => 'Program Studi Contoh',
                    'angkatan' => now()->year - fake()->numberBetween(0, 2),
                    'pilihan_komisi_1_id' => $komisi->random(),
                    'motivasi' => 'Saya ingin belajar menyusun kebijakan dan memastikan aspirasi teman-teman di fakultas saya sampai ke pengambil keputusan.',
                    'status' => fake()->randomElement(StatusPendaftar::cases()),
                ]);
            }
        }

        Rekrutmen::updateOrCreate(['slug' => 'rekrutmen-anggota-pengganti-antarwaktu'], [
            'periode_id' => $periode->id,
            'judul' => 'Rekrutmen Anggota Pengganti Antarwaktu',
            'ringkasan' => 'Pengisian kursi anggota yang kosong untuk Fakultas Sains dan Teknologi.',
            'buka_at' => now()->subMonths(3),
            'tutup_at' => now()->subMonths(3)->addDays(14),
        ]);
    }
}
