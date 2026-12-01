# Sistem Informasi Unit Kesehatan Sekolah (UKS PPLG)

Aplikasi web berbasis **Laravel 12** dan **MySQL** untuk membantu pengelolaan data kunjungan siswa, pencatatan keluhan, serta pemantauan stok obat dan perlengkapan P3K di UKS.

**Demo Online:** [https://uks-pplg-phi.vercel.app/](https://uks-pplg-phi.vercel.app/)

## Fitur Utama
- **Pengelolaan Data Siswa** (Tambah, Tampil, Ubah, Hapus, dan validasi formulir)
- **Pengelolaan Data Obat & P3K** (Tambah, Tampil, Ubah, Hapus, serta validasi nama obat agar tidak ganda)
- **Pengelolaan Riwayat Kunjungan** (Terhubung dengan data siswa dan obat; stok obat otomatis berkurang atau menyesuaikan saat data kunjungan ditambah, diubah, maupun dihapus)

## Fitur Tambahan
- **Masuk & Keluar (Login/Logout)** dengan **Multi Hak Akses** (`Admin` dan `User`)
- **Beranda Statistik** (Jumlah siswa, jumlah kunjungan, kunjungan bulan ini, obat paling sering dipakai, dan peringatan stok menipis)
- **Unggah Foto Obat**
- **Pencarian & Penyaringan Data** pada menu Siswa, Obat, dan Kunjungan
- **Unduh Laporan PDF & Excel** untuk Riwayat Kunjungan UKS
- **Tayang Online (Deploy)** menggunakan Vercel dan database MySQL TiDB Cloud

## Struktur Tabel Database (`uks_pplg`)
- `users` — data akun pengguna dan hak akses (`admin`, `user`)
- `siswas` — data siswa yang berkunjung ke UKS (relasi `1 : N` ke `kunjungans`)
- `obats` — data obat dan perlengkapan P3K (relasi `1 : N` ke `kunjungans`)
- `kunjungans` — riwayat kunjungan siswa, keluhan, dan jumlah obat yang diberikan

## Cara Menjalankan di Komputer Lokal
1. Unduh atau klon repositori ini, lalu pasang paket dependensi:
   ```bash
   composer install
   ```
2. Salin berkas `.env.example` menjadi `.env`, atur koneksi MySQL (`DB_DATABASE=uks_pplg`), lalu buat kunci aplikasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Jalankan migrasi tabel, pengisian data awal, dan tautan penyimpanan gambar:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
4. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```

## Akun Uji Coba (Data Awal)
| Hak Akses | Email | Kata Sandi |
| :--- | :--- | :--- |
| Admin | `adminuksganteng@gmail.com` | `admin123` |
| User (Petugas) | `useruks@gmail.com` | `user123` |
