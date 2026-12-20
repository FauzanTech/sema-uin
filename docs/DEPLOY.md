# Panduan Deploy — Website SEMA

Dua pilihan: **VPS** (disarankan) atau **shared hosting cPanel**. Keduanya butuh PHP 8.4,
MySQL 8 / MariaDB 10.6+, ekstensi `gd` (dengan WebP), `intl`, `mbstring`, `pdo_mysql`, `zip`, `exif`.

## 1. Persiapan di laptop

```bash
npm ci && npm run build          # hasil: public/build
composer install --no-dev --optimize-autoloader
php artisan test                 # pastikan hijau sebelum naik
```

## 2. `.env` produksi

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sema.uin.ac.id
APP_TIMEZONE=Asia/Makassar        # sesuaikan zona waktu kampus

DB_CONNECTION=mysql
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=file               # JANGAN "database": tabel sessions menyimpan IP mentah
SESSION_SECURE_COOKIE=true
CACHE_STORE=file                  # atau redis di VPS
QUEUE_CONNECTION=database

SEMA_NAMA="Senat Mahasiswa UIN ..."
SEMA_EMAIL=...
SEMA_WHATSAPP=62...
SEMA_ALAMAT="..."
SEMA_INSTAGRAM=https://instagram.com/...
```

Jangan isi `ADMIN_PASSWORD` di produksi. Seeder akun admin & akun demo hanya berjalan di lokal.

## 3. VPS (Ubuntu + Nginx)

```bash
git clone https://github.com/FauzanTech/sema-uin.git /var/www/sema && cd /var/www/sema
composer install --no-dev --optimize-autoloader
cp .env.example .env && nano .env && php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=RoleSeeder --force
php artisan storage:link
php artisan optimize && php artisan filament:optimize
chown -R www-data:www-data storage bootstrap/cache
```

Buat Super Admin pertama:

```bash
php artisan tinker
>>> $u = App\Models\User::create(['name' => 'Super Admin', 'email' => 'admin@...', 'password' => 'GANTI-SANDI-KUAT']);
>>> $u->assignRole('super_admin');
```

Nginx: `root /var/www/sema/public;`, `try_files $uri $uri/ /index.php?$query_string;`, dan
`client_max_body_size 20M;` (unggah PDF 15 MB). Pasang HTTPS dengan certbot.

**Queue worker** (systemd/supervisor): `php artisan queue:work --sleep=3 --tries=3 --max-time=3600`

**Scheduler** (crontab `www-data`): `* * * * * cd /var/www/sema && php artisan schedule:run >> /dev/null 2>&1`
— membersihkan audit log lebih dari 365 hari dan sesi kedaluwarsa.

## 4. Shared hosting cPanel

1. Unggah semua file **kecuali** folder `public` ke `~/sema` (di luar `public_html`).
2. Salin isi `public/` (termasuk `public/build`) ke `~/public_html`.
3. Edit `~/public_html/index.php`: ganti `__DIR__.'/../` menjadi `__DIR__.'/../sema/`.
4. Buat database lewat **MySQL Databases**, isi `.env`.
5. Terminal cPanel (atau SSH): `cd ~/sema && php artisan migrate --force && php artisan db:seed --class=RoleSeeder --force && php artisan optimize`
6. Symlink storage: `ln -s ~/sema/storage/app/public ~/public_html/storage`
7. **Cron Jobs** cPanel, tiap menit: `cd ~/sema && php artisan schedule:run >> /dev/null 2>&1`
   Bila tidak bisa menjalankan queue worker, set `QUEUE_CONNECTION=sync`.
8. Pastikan PHP 8.4 dipilih di **MultiPHP Manager** dan `upload_max_filesize`/`post_max_size` ≥ 20M.

## 5. Setelah online

- Ganti `Sitemap:` di `public/robots.txt` menjadi URL lengkap, mis. `Sitemap: https://sema.uin.ac.id/sitemap.xml`, lalu daftarkan di Google Search Console.
- Unggah logo asli ke `public/images/logo-sema.webp` (otomatis dipakai di halaman Tentang) dan `public/og-image.png` (1200×630, gambar pratinjau saat dibagikan).
- Isi konten nyata lewat admin: Halaman → Tentang, Periode (foto bersama & sambutan), Anggota (foto), Regulasi (PDF).
- Hapus data contoh: `php artisan migrate:fresh --force` lalu `db:seed --class=RoleSeeder` **sebelum** mengisi data asli.

## 6. Backup

Yang wajib di-backup: **database** dan folder **`storage/app/dokumen`** (PDF regulasi, lampiran aspirasi, CV)
serta **`storage/app/public`** (foto).

```bash
# harian, simpan 14 hari (crontab)
0 2 * * * mysqldump -u USER -pPASS DB | gzip > ~/backup/db-$(date +\%F).sql.gz && find ~/backup -mtime +14 -delete
0 3 * * * tar czf ~/backup/berkas-$(date +\%F).tgz -C ~/sema/storage/app dokumen public
```

Simpan salinan di luar server (Google Drive organisasi, dsb.). Uji pemulihan setidaknya sekali per semester.

## 7. Performa (target Lighthouse > 90)

- `php artisan optimize` + `filament:optimize` setiap deploy.
- Aktifkan OPcache. Di VPS, `CACHE_STORE=redis`.
- Gambar sudah WebP otomatis; statistik beranda di-cache 10 menit, sitemap 1 jam.
- Font dimuat dari Bunny Fonts dengan `display=swap`.
