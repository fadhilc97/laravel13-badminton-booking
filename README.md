# Sport Hall Tepok Bulu — Sistem Booking Lapangan Badminton

Aplikasi internal untuk mencatat booking lapangan badminton, mencegah jadwal bentrok, mengelola data lapangan & tarif, menandai status pembayaran, serta memantau ringkasan pesanan harian.

> Sistem ini **bukan** booking online untuk pelanggan. Semua booking dicatat oleh admin melalui panel `/admin`.

---

## 1. Teknologi

| Komponen | Versi / Paket |
| --- | --- |
| PHP | `^8.3` (proyek ini dijalankan di PHP 8.5) |
| Laravel | `^13.17` |
| Panel admin | Filament `^5.0` |
| Manajemen role & permission | Filament Shield `^4.3` (Spatie Permission) |
| Autentikasi | Laravel Fortify `^1.45` (login, 2FA, passkey) |
| Komponen UI | Livewire `^4.4`, Flux `^2.13` |
| Aset frontend | Vite + Tailwind CSS v4 (via Vite+ / `vp`) |
| Database | MySQL (default `.env` lokal) / SQLite untuk test |
| Testing | PHPUnit `^12.5` |

---

## 2. Prasyarat

- PHP **8.3+** beserta ekstensi standar Laravel (`pdo_mysql`/`pdo_sqlite`, `mbstring`, `openssl`, `intl`, `zip`, `gd`/`imagick` bila perlu)
- Composer 2
- Node.js 20+ dan npm
- MySQL 8 (atau MariaDB) — untuk database lokal
- (Opsional) Laravel Pao/Boost tersedia lewat dependency dev dan dipakai oleh `composer dev`

---

## 3. Menjalankan Aplikasi dari Nol

### 3.1 Clone & install dependency

```bash
git clone <url-repo> sistem-booking-badminton
cd sistem-booking-badminton

composer install
npm install
```

### 3.2 Siapkan file environment

```bash
cp .env.example .env
php artisan key:generate
```

Lalu sesuaikan isi `.env` (lihat [bagian 4](#4-konfigurasi-environment)). Minimal yang wajib diubah:

- `APP_NAME` (mis. `"Sport Hall Tepok Bulu"`)
- Kredensial database: `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `OPERATIONAL_STARTS_AT` dan `OPERATIONAL_ENDS_AT` (format `HH:MM`)

> **Catatan:** `.env.example` masih memakai default `DB_CONNECTION=sqlite` dan `OPERATIONAL_*=HH:MM`. Jika ingin memakai MySQL, ubah manual ke konfigurasi MySQL.

### 3.3 Buat database & migrasi

```bash
# buat database terlebih dahulu, mis: badminton_booking_system
php artisan migrate
```

Jika database belum ada:

```sql
CREATE DATABASE badminton_booking_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3.4 Seed data awal (opsional)

```bash
php artisan db:seed
```

Seeder default hanya membuat satu user (`Test User` / `test@example.com`). Seeder ini **belum** memberi role admin.

### 3.5 Setup akses panel admin

Panel `/admin` hanya bisa diakses user dengan role `super_admin` (lihat `User::canAccessPanel`). Buat user admin lalu beri role:

```bash
# opsi 1: buat user admin lewat Filament, lalu assign role super_admin
php artisan make:filament-user
php artisan shield:super-admin --user=<id-user>
```

atau jika role `super_admin` belum ada, jalankan dulu:

```bash
php artisan shield:setup
```

### 3.6 Build aset frontend

```bash
npm run build
```

Atau untuk development:

```bash
npm run dev
```

### 3.7 Jalankan aplikasi

Cara tercepat (menjalankan server, queue, log, dan Vite sekaligus via `php artisan dev`):

```bash
composer dev
```

Atau manual di terminal terpisah:

```bash
php artisan serve
npm run dev
```

Akses aplikasi di:

- Landing page: `http://localhost:8000`
- Panel admin: `http://localhost:8000/admin`

### 3.8 Shortcut: `composer setup`

Tersedia script yang merangkum langkah install, copy `.env`, generate key, migrasi, dan build aset:

```bash
composer setup
```

Script ini **tidak** melakukan seeding dan belum mengatur role admin, jadi langkah [3.5](#35-setup-akses-panel-admin) tetap perlu dijalankan.

---

## 4. Konfigurasi Environment

Ringkasan variabel penting di `.env`:

| Variabel | Wajib | Contoh / Default | Keterangan |
| --- | --- | --- | --- |
| `APP_NAME` | Ya | `"Sport Hall Tepok Bulu"` | Nama aplikasi (tampil di UI & email) |
| `APP_ENV` | Ya | `local` | `local` untuk development, `production` saat deploy |
| `APP_KEY` | Ya | hasil `key:generate` | Kunci enkripsi Laravel |
| `APP_DEBUG` | Ya | `true` (lokal) / `false` (produksi) | Jangan `true` di produksi |
| `APP_URL` | Ya | `http://localhost:8000` | URL dasar aplikasi |
| `APP_TIMEZONE` | Ya | `Asia/Jakarta` | Zona waktu untuk perhitungan jadwal & pembayaran |
| `APP_LOCALE` / `APP_FAKER_LOCALE` | Tidak | `en` / `id_ID` | Bahasa default & locale Faker |
| `DB_CONNECTION` | Ya | `mysql` | `mysql` untuk lokal, `sqlite` untuk test |
| `DB_HOST` | Ya | `127.0.0.1` | Host database |
| `DB_PORT` | Ya | `3306` | Port database |
| `DB_DATABASE` | Ya | `badminton_booking_system` | Nama database |
| `DB_USERNAME` | Ya | `root` | User database |
| `DB_PASSWORD` | Ya | — | Password database |
| `SESSION_DRIVER` | Ya | `database` | Menyimpan session di tabel `sessions` |
| `CACHE_STORE` | Ya | `database` | Cache disimpan di tabel `cache` |
| `QUEUE_CONNECTION` | Ya | `database` | Queue disimpan di tabel `jobs` |
| `FILESYSTEM_DISK` | Ya | `local` | Disk penyimpanan file |
| `MAIL_MAILER` | Tidak | `log` | `log` cukup untuk lokal; atur SMTP saat produksi |
| `OPERATIONAL_STARTS_AT` | Ya | `08:00` | Jam buka operasional (format `HH:MM`) |
| `OPERATIONAL_ENDS_AT` | Ya | `22:00` | Jam tutup operasional (format `HH:MM`) |
| `VITE_APP_NAME` | Tidak | `"${APP_NAME}"` | Nama aplikasi untuk aset frontend |

Catatan:

- `OPERATIONAL_*` dibaca di `config/app.php` sebagai `config('app.operational.starts_at')` dan `config('app.operational.ends_at')` (default `08:00`–`22:00`). Variabel ini membatasi jam yang bisa dipilih saat membuat booking.
- `.env.example` tidak menyertakan baris `DB_USERNAME` dan `DB_PASSWORD` yang aktif; tambahkan manual jika memakai MySQL.

---

## 5. Gambaran Struktur Proyek

```
app/
├── Actions/Fortify/          # Aksi kustom Fortify (pembuatan/update user)
├── Console/                  # Command artisan kustom (jika ada)
├── Events/
│   └── BookingPaid.php       # Event saat booking berstatus "paid"
├── Filament/
│   ├── Pages/
│   │   ├── Dashboard.php     # Halaman dashboard admin
│   │   └── Schedule.php      # Halaman jadwal lapangan
│   ├── Resources/
│   │   ├── Bookings/         # CRUD booking (form, infolist, table, pages)
│   │   ├── Courts/           # CRUD lapangan
│   │   └── Prices/           # CRUD tarif sewa
│   └── Widgets/
│       ├── DashboardStatsWidget.php
│       └── TodayBookingsWidget.php
├── Http/
│   ├── Controllers/
│   └── Middleware/
│       └── SetAdminLocale.php  # Memaksa locale panel admin ke "id"
├── Listeners/
│   └── RecordBookingPayment.php # Membuat record Payment saat BookingPaid
├── Livewire/Actions/Logout.php
├── Models/
│   ├── Booking.php
│   ├── BookingItem.php
│   ├── Court.php
│   ├── Price.php
│   ├── Payment.php
│   └── User.php
└── Providers/
    ├── AppServiceProvider.php
    ├── Filament/AdminPanelProvider.php  # Konfigurasi panel /admin
    └── FortifyServiceProvider.php

database/
├── migrations/               # users, cache, jobs, passkeys, 2FA, permission,
│                             # prices, courts, bookings, booking_items, payments
├── factories/                # UserFactory
└── seeders/DatabaseSeeder.php

resources/views/              # Blade: welcome, dashboard, halaman auth/settings, Filament
routes/
├── web.php                   # Route publik & dashboard
├── settings.php              # Route profil, keamanan, tampilan (Fortify/Livewire)
└── console.php

docs/
├── PRD.md                    # Kebutuhan produk
├── DATABASE-DESIGN.md        # Rancangan database
└── mockups/                  # Mockup halaman

tests/
├── Feature/                  # Test booking, pembayaran, widget, dashboard, auth
└── Unit/
```

### Alur domain singkat

- **Booking** memiliki banyak `BookingItem` (satu item = satu lapangan + rentang waktu `starts_at`–`ends_at` beserta `price_per_hour` dan `subtotal`) dan banyak `Payment`.
- **Booking → BookingItem** menyimpan snapshot `court_name` dan harga saat booking dibuat.
- Saat `payment_status` berubah/tersimpan menjadi `paid`, model `Booking` memicu event `BookingPaid`. Listener `RecordBookingPayment` otomatis membuat `Payment` dengan status `done` sebesar `total_amount`.
- Panel admin (`/admin`) memakai Filament Shield dan middleware `SetAdminLocale` yang memaksa bahasa Indonesia.

---

## 6. Testing & Kualitas Kode

```bash
# jalankan seluruh test
php artisan test

# test tertentu
php artisan test --compact tests/Feature/BookingFormTest.php

# format kode (Pint)
vendor/bin/pint --dirty --format agent

# cek tipe (PHPStan/Larastan)
composer types:check

# cek semua (config clear + lint check + phpstan + test)
composer test
```

Test memakai SQLite in-memory (`phpunit.xml`) sehingga tidak membutuhkan database MySQL.

---

## 7. Deploy ke Server

Target deploy umum: VPS Linux dengan **Nginx + PHP-FPM**, MySQL, Composer, Node.js, dan Git. Aplikasi dijalankan dengan document root mengarah ke folder `public/`.

### 7.1 Siapkan server

1. Install kebutuhan dasar: PHP 8.3+ (beserta ekstensi `pdo_mysql`, `mbstring`, `openssl`, `intl`, `zip`, `gd`, `bcmath`, `xml`, `curl`), Composer, Node.js, MySQL, Nginx, dan Git.
2. Buat database dan user MySQL khusus aplikasi:

   ```sql
   CREATE DATABASE badminton_booking_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'badminton'@'localhost' IDENTIFIED BY '<password-kuat>';
   GRANT ALL PRIVILEGES ON badminton_booking_system.* TO 'badminton'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. Clone repositori ke direktori aplikasi, misalnya `/var/www/badminton`:

   ```bash
   sudo mkdir -p /var/www/badminton
   sudo chown $USER:$USER /var/www/badminton
   git clone <url-repo> /var/www/badminton
   cd /var/www/badminton
   ```

### 7.2 Instal dependency & konfigurasi environment

```bash
composer install --no-dev --optimize-autoloader
npm ci
cp .env.example .env
php artisan key:generate
```

Sesuaikan `.env` produksi (minimal):

| Variabel | Nilai produksi |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://domain-anda.com` |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` / `DB_PORT` | host & port MySQL |
| `DB_DATABASE` | `badminton_booking_system` |
| `DB_USERNAME` / `DB_PASSWORD` | user MySQL khusus aplikasi |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `MAIL_*` | konfigurasi SMTP jika email/verifikasi dipakai |
| `OPERATIONAL_STARTS_AT` / `OPERATIONAL_ENDS_AT` | jam operasional, mis. `08:00` / `22:00` |

### 7.3 Build aset & migrasi database

```bash
npm run build
php artisan migrate --force
```

Buat akun admin dan berikan role `super_admin` (jika belum ada):

```bash
php artisan make:filament-user
php artisan shield:super-admin --user=<id-user>
```

### 7.4 Optimasi & permission folder

```bash
php artisan optimize
php artisan filament:optimize
```

Pastikan folder berikut dapat ditulis oleh user PHP-FPM (`www-data` pada umumnya):

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
```

### 7.5 Konfigurasi Nginx

Contoh konfigurasi minimal (document root wajib ke `public/`):

```nginx
server {
    listen 80;
    server_name domain-anda.com;
    root /var/www/badminton/public;

    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.5-fpm.sock; # sesuaikan versi PHP
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan site, reload Nginx, dan pasang HTTPS (mis. dengan Certbot):

```bash
sudo ln -s /etc/nginx/sites-available/badminton /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

### 7.6 Queue worker (opsional namun disarankan)

Karena `QUEUE_CONNECTION=database`, jalankan queue worker sebagai service Supervisor (atau systemd) agar job latar belakang tetap diproses:

```ini
[program:badminton-worker]
command=php /var/www/badminton/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/badminton/storage/logs/worker.log
```

Aplikasi ini belum memiliki scheduled task di `routes/console.php`; jika nanti ditambahkan, daftarkan cron:

```cron
* * * * * cd /var/www/badminton && php artisan schedule:run >> /dev/null 2>&1
```

---

## 8. Memperbarui Aplikasi saat Ada Perubahan Kode

Lakukan langkah berikut setiap kali menarik perubahan dari repositori:

```bash
cd /var/www/badminton

# 1. (Disarankan) backup database terlebih dahulu, lihat bagian 9
# 2. Aktifkan mode maintenance agar user tidak melihat proses deploy
php artisan down --retry=60

# 3. Ambil kode terbaru
git pull origin main

# 4. Install dependency bila composer.json / package.json berubah
composer install --no-dev --optimize-autoloader
npm ci

# 5. Build ulang aset frontend
npm run build

# 6. Jalankan migrasi baru (aman untuk data yang sudah ada)
php artisan migrate --force

# 7. Bersihkan & bangun ulang cache
php artisan optimize:clear
php artisan optimize
php artisan filament:optimize

# 8. Restart queue worker jika berjalan (setiap perubahan kode PHP)
sudo supervisorctl restart badminton-worker

# 9. Kembalikan aplikasi ke mode normal
php artisan up
```

Catatan:

- Selalu jalankan `php artisan migrate --force` sebelum `up`; jangan pernah mengedit migrasi yang sudah berjalan di produksi — buat migrasi baru.
- Jika `.env` berubah, cache akan terbentuk ulang pada langkah `php artisan optimize`.
- Jika memakai `php artisan shield:generate` untuk permission baru, jalankan sebelum `filament:optimize`.
- Untuk rollback cepat, checkout commit/tag sebelumnya lalu ulangi langkah 4–8.

---

## 9. Mencadangkan Database

Database MySQL adalah satu-satunya sumber data penting (booking, pembayaran, lapangan, tarif, user). Cadangkan secara rutin, minimal sebelum setiap deploy.

### Backup manual

```bash
mysqldump -u badminton -p \
  --single-transaction --routines --triggers \
  badminton_booking_system | gzip > ~/backup/badminton-$(date +%Y%m%d-%H%M%S).sql.gz
```

- `--single-transaction` menghasilkan snapshot konsisten tanpa mengunci tabel InnoDB.
- Simpan hasil backup di luar server aplikasi (mis. object storage / server lain).

### Backup otomatis harian (cron)

Tambahkan pada crontab user yang memiliki akses backup:

```cron
0 2 * * * mysqldump -u badminton -p'<password>' --single-transaction --routines --triggers badminton_booking_system | gzip > /home/backup/badminton-$(date +\%Y\%m\%d).sql.gz
```

Hapus backup lama secara berkala (mis. simpan 14 hari terakhir) agar disk tidak penuh.

### Restore

```bash
# 1. Hentikan aplikasi agar tidak ada penulisan selama restore
php artisan down

# 2. Kembalikan data
gunzip -c /home/backup/badminton-20260101.sql.gz | mysql -u badminton -p badminton_booking_system

# 3. Jalankan migrasi bila backup lebih lama dari versi kode saat ini
php artisan migrate --force
php artisan optimize:clear

# 4. Aktifkan kembali aplikasi
php artisan up
```

Uji proses restore secara berkala di database terpisah untuk memastikan file backup benar-benar dapat dipakai.

---

## 10. Troubleshooting Singkat

- **Perubahan `.env` tidak terbaca:** jalankan `php artisan config:clear`.
- **Aset tidak muncul / error "Unable to locate file in Vite manifest":** jalankan `npm run build` atau `npm run dev`.
- **Tidak bisa login ke `/admin`:** pastikan user sudah memiliki role `super_admin` (`php artisan shield:super-admin --user=<id-user>`).
- **Perubahan migrasi/model tidak terlihat di admin:** jalankan `php artisan optimize:clear` dan `php artisan filament:optimize-clear` bila perlu.
- **Data tidak sesuai jam operasional:** periksa `OPERATIONAL_STARTS_AT` / `OPERATIONAL_ENDS_AT` dan `APP_TIMEZONE`.
