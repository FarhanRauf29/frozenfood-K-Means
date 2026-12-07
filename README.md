# Frozen Food Inventory

Aplikasi web untuk mengelola persediaan dan transaksi bisnis frozen food. Aplikasi dibuat dengan Laravel 12, PHP 8.2+, dan Vite.

## Fitur

- Pengelolaan produk, kategori, subkategori, dan merek
- Pengelolaan stok serta barang masuk dan keluar
- Pengelolaan pelanggan, pemasok, staf, dan penjualan
- Impor data menggunakan file spreadsheet
- Autentikasi dan halaman administrasi

## Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi `pdo_sqlite`, `mbstring`, dan `zip`
- Composer
- Node.js 20 atau lebih baru dan npm

## Menjalankan di Windows

Jalankan perintah berikut dari folder proyek di PowerShell:

```powershell
Copy-Item .env.example .env
composer install
npm ci
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Untuk pengembangan frontend dengan hot reload, jalankan `npm run dev` di terminal terpisah.

Pastikan ekstensi `pdo_sqlite` dan `sqlite3` aktif pada `php.ini` yang digunakan oleh PHP CLI. Konfigurasi database bawaan memakai SQLite. Sesuaikan variabel `DB_*` di `.env` jika menggunakan database lain.

## Pengujian

```powershell
php artisan test
npm run build
```

Pengujian menggunakan SQLite in-memory dan memerlukan ekstensi `pdo_sqlite`.

## Deploy ke Vercel

Proyek ini memakai Dockerfile dengan FrankenPHP untuk Vercel Container Runtime. Container Runtime Vercel saat ini berstatus Beta. Hubungkan repository ini ke Vercel dengan root directory di root proyek; `Dockerfile`, `Caddyfile`, dan `vercel.json` sudah disiapkan.

### Konfigurasi produksi

1. Buat database PostgreSQL ter-host (misalnya melalui Vercel Marketplace) dan gunakan koneksi yang dapat diakses dari deployment.
2. Tambahkan environment variables di **Vercel → Project Settings → Environment Variables**:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:<kunci-yang-dibuat-sekali>
   APP_URL=https://<domain-vercel-anda>
   DB_CONNECTION=pgsql
   DB_URL=<connection-string-postgresql-dari-provider>
   CACHE_STORE=database
   SESSION_DRIVER=database
   QUEUE_CONNECTION=database
   LOG_CHANNEL=stderr
   ```

   Buat nilai `APP_KEY` satu kali dengan `php artisan key:generate --show`. Jangan masukkan `.env` atau rahasia ke Git. Gunakan `DB_URL` dengan TLS sesuai format connection string dari provider.

   Integrasi Neon di Vercel dapat membuat variabel `DB_DATABASE_URL`; konfigurasi PostgreSQL menerima variabel tersebut sebagai fallback jika `DB_URL` tidak tersedia.
3. Jalankan migrasi terhadap database produksi dari komputer yang memiliki PHP dan ekstensi `pdo_pgsql`, setelah mengatur `DB_CONNECTION=pgsql` dan `DB_URL` yang sama di `.env` lokal:

   ```powershell
   php artisan migrate --force
   ```

   Migrasi tidak dijalankan otomatis saat container mulai. Jangan jalankan `php artisan db:seed` untuk produksi: seeder bawaan membuat akun demo `test@example.com`.
4. Deploy dari dashboard Vercel (import repository dan pilih Production) atau jalankan `vercel deploy --prod` setelah menghubungkan proyek dengan Vercel CLI.

Deployment membuat skema baru yang kosong; database SQLite lokal tidak ikut dipublikasikan atau diimpor.

### Penyimpanan file

Vercel tidak menyediakan disk lokal persisten antar instance. Foto staf yang saat ini disimpan pada disk `public` lokal dapat hilang atau tidak tersedia di instance lain. Sebelum memakai upload di produksi, hubungkan `FILESYSTEM_DISK` ke object storage persisten (S3-compatible) dan konfigurasi kredensialnya di environment variables Vercel.

## Keamanan

Jangan unggah `.env`, kredensial, atau database lokal ke GitHub. Simpan konfigurasi lokal di `.env`; gunakan `.env.example` sebagai templat tanpa rahasia.
