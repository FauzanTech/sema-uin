<?php

/*
| Profil organisasi dari halaman /organisasi dan /pengurus situs lama.
| Deskripsi & tugas komisi serta pemetaan kategori adalah rumusan awal
| (tidak ada di situs lama) dan bisa disunting lewat admin.
*/

return [
    'prodi' => [
        'HTN' => 'Hukum Tata Negara',
        'HKI' => 'Hukum Keluarga Islam',
        'PMH' => 'Perbandingan Mazhab dan Hukum',
        'HES' => 'Hukum Ekonomi Syariah',
        'IF' => 'Ilmu Falak',
        'IH' => 'Ilmu Hukum',
    ],

    'komisi' => [
        ['nama' => 'Komisi Disiplin', 'singkatan' => 'Disiplin', 'deskripsi' => 'Menjaga tata tertib, etika, dan kedisiplinan kelembagaan di lingkungan SEMA-FSH.',
            'tugas' => ['Menegakkan tata tertib dan etika kelembagaan', 'Memantau kehadiran dan kinerja pengurus']],
        ['nama' => 'Komisi Penyaluran Aspirasi', 'singkatan' => 'Aspirasi', 'deskripsi' => 'Menampung, mengkaji, dan menyalurkan aspirasi mahasiswa kepada pihak yang berwenang.',
            'tugas' => ['Mengelola aspirasi, pertanyaan, dan keluhan yang masuk', 'Meneruskan aspirasi ke pimpinan fakultas dan mengawal tanggapannya']],
        ['nama' => 'Komisi Penetapan Kebijakan', 'singkatan' => 'Kebijakan', 'deskripsi' => 'Menyusun dan membahas rancangan kebijakan serta produk hukum kelembagaan mahasiswa.',
            'tugas' => ['Menyusun dan membahas rancangan kebijakan', 'Menghimpun peraturan yang berlaku di lingkungan kampus']],
        ['nama' => 'Komisi Pengawasan', 'singkatan' => 'Pengawasan', 'deskripsi' => 'Mengawasi pelaksanaan regulasi, program kerja, dan anggaran lembaga kemahasiswaan fakultas.',
            'tugas' => ['Mengawasi pelaksanaan regulasi secara konsisten', 'Memantau program kerja dan anggaran lembaga kemahasiswaan']],
    ],

    'kategori_aspirasi' => [
        'Akademik & Dosen' => 'Aspirasi',
        'Fasilitas Kampus' => 'Aspirasi',
        'UKT & Beasiswa' => 'Aspirasi',
        'Layanan Administrasi' => 'Aspirasi',
        'Dana & Kegiatan Kemahasiswaan' => 'Pengawasan',
        'Kebijakan & Regulasi' => 'Kebijakan',
        'Etika & Kedisiplinan' => 'Disiplin',
        'Lainnya' => 'Aspirasi',
    ],

    'periode' => [
        'nama' => '2025-2026',
        'slug' => '2025-2026',
        'mulai' => '2025-01-01',
        'selesai' => '2026-12-31',
        'is_aktif' => true,
        'foto_bersama_caption' => 'Pengurus Senat Mahasiswa Fakultas Syariah dan Hukum UIN Alauddin Makassar periode 2025-2026.',
    ],

    'foto_bersama' => '2025/02/foto-pengurus-rs.jpg',

    // [nama, jabatan, komisi, foto]
    'pengurus' => [
        ['Aqil Abdan Syakuran', 'ketua', null, '2025/03/Aqil-Abdan-Syakuran.jpg'],
        ['Muhammad Edi Nursyam', 'wakil_ketua', null, '2025/03/Muhammad-Edi-Nursyam.jpg'],
        ['Nurul Ainun Arifin', 'sekretaris', null, '2025/03/Nurul-Ainun-Arifin.jpg'],
        ['Wildan Qadli', 'wakil_sekretaris', null, '2025/03/Wildan-Qadli.jpg'],
        ['Muhammad Falih Al Afif', 'bendahara', null, '2025/03/Muhammad-Falih-Al-Afif.jpg'],
        ['Fauzan Montanah', 'wakil_bendahara', null, '2025/03/Fauzan-Montanah.jpg'],
        ['Ammar Gazali', 'ketua_komisi', 'Disiplin', '2025/03/Ammar-Gazali.jpg'],
        ['Subhan Sujudi', 'anggota', 'Disiplin', null],
        ['Muhammad Sabda N', 'anggota', 'Disiplin', null],
        ['Husairi', 'ketua_komisi', 'Aspirasi', '2025/03/Husairi.jpg'],
        ['Puspa Dilla', 'anggota', 'Aspirasi', '2025/03/Gambar-WhatsApp-2025-11-22-pukul-00.27.23_30681f9d.jpg'],
        ['Syahrul Ramadhan', 'ketua_komisi', 'Kebijakan', '2025/04/Syahrul-Ramadhan.jpg'],
        ['Seksama Budi Agung', 'anggota', 'Kebijakan', '2025/03/Seksama-Budi-Agung.jpg'],
        ['Fatahillah Syahadah', 'anggota', 'Kebijakan', '2025/03/Fatahillah-Syahadah.jpg'],
        ['Muh. Sayed Yasin Al-Khadar', 'ketua_komisi', 'Pengawasan', '2025/03/Muh.-Sayed-Yasin-Al-Khadar.jpg'],
        ['Muhammad Fauzan', 'anggota', 'Pengawasan', '2025/04/Muhammad-Fauzan.jpg'],
        ['Chaerul Izzuddin', 'anggota', 'Pengawasan', null],
    ],

    'tentang' => [
        'judul' => 'Tentang Organisasi',
        'ringkasan' => 'Senat Mahasiswa Fakultas Syariah dan Hukum (SEMA-FSH) UIN Alauddin Makassar adalah lembaga legislatif mahasiswa di tingkat fakultas.',
        'isi' => '<p>Senat Mahasiswa Fakultas Syariah dan Hukum (SEMA-FSH) UIN Alauddin Makassar merupakan organisasi normatif yang berfungsi sebagai lembaga legislatif mahasiswa di tingkat fakultas. Sebagai bagian dari kelembagaan non-struktural, SEMA-FSH menampung dan menyalurkan aspirasi mahasiswa melalui fungsi legislasi serta menjadi ruang advokasi terhadap isu-isu akademik dan kemahasiswaan.</p><p>Selain menjalankan fungsi legislasi, SEMA-FSH juga berperan dalam membangun budaya demokrasi dan intelektual di lingkungan kampus. Melalui sinergi dengan lembaga eksekutif dan pelibatan aktif mahasiswa, SEMA-FSH berkomitmen menjadi wadah yang aspiratif, partisipatif, dan bertanggung jawab dalam mewujudkan kehidupan organisasi yang progresif dan berkeadilan.</p>',
        'blok' => [
            'visi' => 'SEMA-FSH sebagai organisasi normatif di tingkat fakultas menampung dan menyalurkan aspirasi dalam bentuk peran-peran legislasi yang merupakan subsistem kelembagaan non-struktural di tingkat fakultas.',
            'misi' => ['Memastikan akuntabilitas organisasi.', 'Mengawasi pelaksanaan regulasi secara konsisten.', 'Membangun budaya dialog yang inklusif.'],
            'fungsi' => [
                ['judul' => 'Legislasi', 'ikon' => 'timbangan', 'deskripsi' => 'Menjalankan peran-peran legislasi mahasiswa di tingkat fakultas.'],
                ['judul' => 'Pengawasan', 'ikon' => 'mata', 'deskripsi' => 'Mengawasi pelaksanaan regulasi secara konsisten dan memastikan akuntabilitas organisasi.'],
                ['judul' => 'Aspirasi & Advokasi', 'ikon' => 'megafon', 'deskripsi' => 'Menampung dan menyalurkan aspirasi mahasiswa, serta menjadi ruang advokasi isu akademik dan kemahasiswaan.'],
            ],
            'capaian' => [
                ['angka' => '8', 'label' => 'Tahun Pengabdian'],
                ['angka' => '50', 'label' => 'Sidang & Rapat Kerja'],
                ['angka' => '100', 'label' => 'Kegiatan Aspiratif'],
                ['angka' => '150', 'label' => 'Mahasiswa Terlibat'],
            ],
        ],
    ],
];
