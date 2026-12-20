# Foto untuk seeder (opsional)

Taruh foto di sini, lalu jalankan `php artisan migrate:fresh --seed`.
Semua foto dikonversi ke WebP (metadata EXIF/GPS dibuang) dan disimpan di `storage/app/public`.

| File | Dipakai untuk |
|---|---|
| `foto-bersama.jpg` (atau .png/.webp) | Foto bersama pengurus periode aktif di beranda. Disarankan lanskap, lebar min. 2000 px. |
| `anggota/{slug-nama}.jpg` | Foto tiap pengurus, mis. `anggota/muhammad-rizky-ramadhan.jpg`. Disarankan potret 4:5, min. 600 px. |

Tanpa foto, beranda menampilkan mozaik inisial dan avatar inisial.
Di produksi, foto diunggah lewat panel admin (Tahap 6), bukan lewat folder ini.

Catatan: foto wajah pengurus adalah data pribadi. Pertimbangkan untuk tidak meng-commit folder ini ke repo publik.
