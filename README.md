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

## Keamanan

Jangan unggah `.env`, kredensial, atau database lokal ke GitHub. Simpan konfigurasi lokal di `.env`; gunakan `.env.example` sebagai templat tanpa rahasia.
