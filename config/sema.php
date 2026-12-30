<?php

/*
| Identitas lembaga. Ubah lewat .env tanpa menyentuh kode.
*/

return [
    'nama' => env('SEMA_NAMA', 'Senat Mahasiswa FSH UIN Alauddin Makassar'),
    'nama_pendek' => env('SEMA_NAMA_PENDEK', 'SEMA-FSH UINAM'),
    'kampus' => env('SEMA_KAMPUS', 'UIN Alauddin Makassar'),

    'fakultas' => env('SEMA_FAKULTAS', 'Fakultas Syariah dan Hukum'),

    'kontak' => [
        'email' => env('SEMA_EMAIL', 'official.semafshuinam@gmail.com'),
        'whatsapp' => env('SEMA_WHATSAPP', '6285956497400'),
        'alamat' => env('SEMA_ALAMAT', 'Jl. Sultan Alauddin No. 63, Romangpolong, Kec. Somba Opu, Kabupaten Gowa, Sulawesi Selatan'),
        'jam_layanan' => env('SEMA_JAM_LAYANAN'),
        'saluran_whatsapp' => env('SEMA_SALURAN_WHATSAPP', 'https://whatsapp.com/channel/0029Vb5cPXq2P59tjXKIwW3a'),
        'maps_url' => env('SEMA_MAPS_URL', 'https://maps.app.goo.gl/dYf6apcjT6CC3GNs6'),
    ],

    'sosial' => array_filter([
        'Instagram' => env('SEMA_INSTAGRAM', 'https://www.instagram.com/semafshuinam/'),
        'TikTok' => env('SEMA_TIKTOK'),
        'YouTube' => env('SEMA_YOUTUBE', 'https://youtube.com/@semafshuinam'),
        'Facebook' => env('SEMA_FACEBOOK', 'https://www.facebook.com/fsh.uin.alauddin/'),
        'X' => env('SEMA_X', 'https://x.com/semafshuinam'),
    ]),

    // Batas unggah (KB)
    'upload' => [
        'lampiran_aspirasi' => 5120,
        'pdf' => 15360,
        'cv' => 2048,
        'naskah' => 10240,
        'gambar' => 4096,
    ],
];
