<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $totalKunjungan = Kunjungan::count();
        $kunjunganBulanIni = Kunjungan::whereMonth('tanggal_kunjungan', now()->month)
            ->whereYear('tanggal_kunjungan', now()->year)
            ->count();

        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])->latest()->take(5)->get();
        $obatMenipis = Obat::where('jumlah_stok', '<=', 10)->get();
        $obatTerbanyak = Kunjungan::selectRaw('obat_id, SUM(jumlah_obat) as total')
            ->whereNotNull('obat_id')
            ->groupBy('obat_id')
            ->with('obat')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalSiswa',
            'totalObat',
            'totalKunjungan',
            'kunjunganBulanIni',
            'kunjunganTerbaru',
            'obatMenipis',
            'obatTerbanyak'
        ));
    }
}
