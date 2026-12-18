# KedaiKita

Aplikasi web Laravel untuk kebutuhan inventaris, peringatan stok minimum, pemesanan, dan antrean di KedaiKita (Project Akhir PBKK). Awalnya proses di kedai masih mengandalkan pencatatan manual yang rawan selisih stok dan antrean kurang terpantau, lalu dirapikan ke alur web dengan transaksi database (`DB::transaction`) supaya penyimpanan pesanan dan pemotongan stok jalan bersamaan.

## Ringkasan Fitur & Struktur
- **Sisi Pelanggan (`user`)**: lihat menu dan sisa stok, buat pesanan (tunai/QRIS), cek nomor antrean (`KD-xxx`), dan buka riwayat pesanan.
- **Sisi Admin / Kasir (`admin`)**: CRUD menu dan restok, pantau peringatan stok minimum (`stok_minimum`), update status pesanan/pembayaran, dan cek rekap transaksi selesai.
- **Relasi & Validasi**: autentikasi bawaan Laravel, `RoleMiddleware`, `StorePesananRequest`, serta relasi `users` -> `pesanans` -> `detail_pesanans` <- `menus`.

## Kebutuhan Lokal
- PHP 8.2+ & Composer
- Node.js & NPM
- MySQL / MariaDB (schema lokal: `db_kedaikita`)
- Git

## Cara Menjalankan
1. Clone repo:
   ```bash
   git clone https://github.com/widyy123/sistem_kedai_umkm_pbkk.git
   cd sistem_kedai_umkm_pbkk
   ```
2. Salin `.env` dan generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Buat database `db_kedaikita` di MySQL (`CREATE DATABASE IF NOT EXISTS db_kedaikita;`), lalu isi `DB_*` di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_kedaikita
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Install dependensi:
   ```bash
   composer install
   npm install
   ```
5. Migrasi dan seed data awal:
   ```bash
   php artisan migrate --seed
   ```
6. Build aset dan jalankan server:
   ```bash
   npm run build
   php artisan serve
   ```
   Untuk edit tampilan sambil jalan, `php artisan serve` dan `npm run dev` bisa dipisah di dua terminal.

## Akun Admin (Seeder Lokal)
Diambil dari `database/seeders/DatabaseSeeder.php` (hanya untuk kebutuhan lokal/tugas; ganti atau batasi kalau repo dipakai di luar penilaian):

| Nama | Email | Password | Role |
| :--- | :--- | :--- | :--- |
| Widya Rustri Pratiwi | `pratiwiiwidya116@gmail.com` | `W123456` | `admin` |
| Aisyah Azzahra | `aisyahazzahra@gmail.com` | `A1234567` | `admin` |
| Afifah Chairunnisya | `afifahchairunnisya@gmail.com` | `F12345678` | `admin` |

## Pengujian
```bash
php artisan test
```

## Pembagian Tugas Tim
Mengikuti pembagian peran di panduan PBKK (semua anggota tetap ikut review alur dan siap tanya jawab individu):

| Anggota | Peran | Cakupan Kerja di KedaiKita |
| :--- | :--- | :--- |
| **Widya Rustri Pratiwi** | Backend & Data | Migrasi & seeder (`DatabaseSeeder`, `MenuSeeder`), model/relasi (`User`, `Menu`, `Pesanan`, `DetailPesanan`), `RoleMiddleware`, `StorePesananRequest`, transaksi stok & antrean, repo/Git, serta sinkronisasi ERD & Class Diagram. |
| **Aisyah Azzahra** | Frontend & Integrasi | Blade views (`resources/views/user/*`, `admin/*`, `auth/*`, `layouts/app.blade.php`), styling & Vite, alur form/antrean, menjaga `name="..."` dan `id` tetap cocok dengan validasi backend. |
| **Afifah Chairunnisya** | QA & Dokumentasi | Skenario uji (normal, input invalid, akses terlarang, batas) termasuk `AntreanEstimasiTest`, uji 2 pengguna + metrik sebelum/sesudah & revisi, `README.md`, laporan 5-8 halaman, slide (maks. 8), logbook & refleksi. |
