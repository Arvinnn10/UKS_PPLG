# Sistem Informasi Unit Kesehatan Sekolah (UKS PPLG)

Aplikasi web berbasis **Laravel 12** dan **MySQL** untuk membantu pengelolaan data kunjungan siswa, pencatatan keluhan, serta pemantauan stok obat & perlengkapan P3K di UKS.

## Fitur Utama
- **CRUD Data Siswa** (Tambah, Tampil, Ubah, Hapus + validasi form)
- **CRUD Data Obat & P3K** (Tambah, Tampil, Ubah, Hapus + validasi nama obat unik & stok)
- **CRUD Riwayat Kunjungan** (Relasi `siswa` & `obat`, stok obat otomatis berkurang/sinkron saat tambah, ubah, dan hapus)

## Fitur Tambahan
- **Login & Logout** + **Multi Role** (`admin` & `user`)
- **Dashboard Statistik** (Total siswa, total kunjungan, kunjungan bulan ini, obat sering dipakai, dan peringatan stok menipis)
- **Upload Foto Obat**
- **Pencarian & Filter Data** (Siswa, Obat, dan Kunjungan)
- **Export Laporan PDF & Excel** (Riwayat Kunjungan UKS)
- **Deploy Online** (Vercel + TiDB Cloud MySQL)

## Struktur Database (`uks_pplg`)
- `users` — akun pengguna & role (`admin`, `user`)
- `siswas` — data siswa yang berkunjung (`1 : N` ke `kunjungans`)
- `obats` — data obat & perlengkapan P3K (`1 : N` ke `kunjungans`)
- `kunjungans` — riwayat kunjungan siswa dan jumlah obat yang diberikan

## Cara Menjalankan di Lokal
1. Clone repository ini lalu install dependency:
   ```bash
   composer install
   ```
2. Salin `.env.example` menjadi `.env`, atur koneksi MySQL (`DB_DATABASE=uks_pplg`), lalu generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Jalankan migration, seeder, dan storage link:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Akun Demo (Seeder)
| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@uks.test` | `password` |
| User | `user@uks.test` | `password` |
