<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::with(['siswa', 'obat']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('keluhan', 'like', '%' . $request->search . '%')
                  ->orWhereHas('siswa', function ($s) use ($request) {
                      $s->where('nama', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        $kunjungan = $query->latest()->get();
        return view('kunjungan.index', compact('kunjungan'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $obat = Obat::all();
        return view('kunjungan.create', compact('siswa', 'obat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'nullable|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string|max:255',
            'jumlah_obat' => 'required|integer|min:0',
        ]);

        if ($request->obat_id && $request->jumlah_obat > 0) {
            $obat = Obat::find($request->obat_id);
            if ($obat->jumlah_stok < $request->jumlah_obat) {
                return back()->withInput()->with('error', 'Stok obat tidak mencukupi!');
            }
            $obat->decrement('jumlah_stok', $request->jumlah_obat);
        }

        Kunjungan::create($data);

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswa = Siswa::all();
        $obat = Obat::all();
        return view('kunjungan.edit', compact('kunjungan', 'siswa', 'obat'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'nullable|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string|max:255',
            'jumlah_obat' => 'required|integer|min:0',
        ]);

        if ($kunjungan->obat_id && $kunjungan->jumlah_obat > 0) {
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
        }

        if ($request->obat_id && $request->jumlah_obat > 0) {
            $obat = Obat::find($request->obat_id);
            if ($obat->jumlah_stok < $request->jumlah_obat) {
                if ($kunjungan->obat_id && $kunjungan->jumlah_obat > 0) {
                    Obat::where('id', $kunjungan->obat_id)->decrement('jumlah_stok', $kunjungan->jumlah_obat);
                }
                return back()->withInput()->with('error', 'Stok obat tidak mencukupi!');
            }
            $obat->decrement('jumlah_stok', $request->jumlah_obat);
        }

        $kunjungan->update($data);

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diubah.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        if ($kunjungan->obat_id && $kunjungan->jumlah_obat > 0) {
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
        }

        $kunjungan->delete();

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $kunjungan = Kunjungan::with(['siswa', 'obat'])->latest()->get();
        $pdf = Pdf::loadView('kunjungan.pdf', compact('kunjungan'));

        return $pdf->download('laporan-kunjungan-uks.pdf');
    }

    public function exportExcel()
    {
        $kunjungan = Kunjungan::with(['siswa', 'obat'])->latest()->get();

        return response()
            ->view('kunjungan.excel', compact('kunjungan'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="laporan-kunjungan-uks.xls"');
    }
}
