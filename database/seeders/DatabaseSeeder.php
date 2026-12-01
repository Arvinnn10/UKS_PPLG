<?php

namespace Database\Seeders;

use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'adminuksganteng@gmail.com'],
            [
                'name' => 'Admin UKS',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'useruks@gmail.com'],
            [
                'name' => 'Petugas UKS',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        Siswa::firstOrCreate(
            ['nama' => 'Ahmad Fauzan'],
            [
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567890',
            ]
        );

        Siswa::firstOrCreate(
            ['nama' => 'Rizky Pratama'],
            [
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567891',
            ]
        );

        Siswa::firstOrCreate(
            ['nama' => 'Dinda Putri'],
            [
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081234567892',
            ]
        );

        Obat::firstOrCreate(
            ['nama_obat' => 'Paracetamol'],
            [
                'foto' => 'obat/paracetamol.jpg',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => 50,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2027-12-31',
            ]
        );

        Obat::firstOrCreate(
            ['nama_obat' => 'Antasida'],
            [
                'foto' => 'obat/antasidadoen.png',
                'kategori' => 'Obat Maag',
                'jumlah_stok' => 30,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2027-12-31',
            ]
        );

        Obat::firstOrCreate(
            ['nama_obat' => 'Plester Luka'],
            [
                'foto' => 'obat/plester.jpg',
                'kategori' => 'Perlengkapan P3K',
                'jumlah_stok' => 100,
                'satuan' => 'pcs',
                'tanggal_kadaluarsa' => '2028-06-30',
            ]
        );
    }
}
