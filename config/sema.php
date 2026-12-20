<?php

/*
| Identitas lembaga. Ubah lewat .env tanpa menyentuh kode.
*/

return [
    'nama' => env('SEMA_NAMA', 'Senat Mahasiswa UIN'),
    'nama_pendek' => env('SEMA_NAMA_PENDEK', 'SEMA UIN'),
    'kampus' => env('SEMA_KAMPUS', 'Universitas Islam Negeri'),

    'kontak' => [
        'email' => env('SEMA_EMAIL', 'sema@uin.ac.id'),
        'whatsapp' => env('SEMA_WHATSAPP', '6281234567890'),
        'alamat' => env('SEMA_ALAMAT', 'Gedung Student Center Lt. 2, Kampus I UIN'),
        'jam_layanan' => env('SEMA_JAM_LAYANAN', 'Senin–Jumat, 09.00–16.00'),
        'maps_url' => env('SEMA_MAPS_URL'),
    ],

    'sosial' => array_filter([
        'Instagram' => env('SEMA_INSTAGRAM', 'https://instagram.com/semauin'),
        'TikTok' => env('SEMA_TIKTOK', 'https://tiktok.com/@semauin'),
        'YouTube' => env('SEMA_YOUTUBE', 'https://youtube.com/@semauin'),
        'X' => env('SEMA_X'),
    ]),

    // Batas unggah (KB)
    'upload' => [
        'lampiran_aspirasi' => 5120,
        'pdf' => 15360,
        'cv' => 2048,
        'gambar' => 4096,
    ],
];
