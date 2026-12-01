<?php

namespace Database\Seeders;

use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

// --------------------------INI NAMA SISWANYA---------------------------

        Siswa::create([
            'nama' => 'Ahmad Fauzan',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
        ]);

        Siswa::create([
            'nama' => 'Rizky Pratama',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567891',
        ]);

        Siswa::create([
            'nama' => 'Dinda Putri',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '081234567892',
        ]);

// --------------------------INI OBATNYAAAA---------------------------

        Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 50,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        Obat::create([
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 30,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        Obat::create([
            'nama_obat' => 'Plester Luka',
            'kategori' => 'Perlengkapan P3K',
            'jumlah_stok' => 100,
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => '2028-06-30',
        ]);
    }
}
