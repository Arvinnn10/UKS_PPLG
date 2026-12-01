<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $query = Obat::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_obat', 'like', '%' . $request->search . '%')
                  ->orWhere('kategori', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->stok === 'menipis') {
            $query->where('jumlah_stok', '<=', 10);
        }

        $obat = $query->latest()->get();
        return view('obat.index', compact('obat'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_obat' => 'required|string|max:255|unique:obats,nama_obat',
            'kategori' => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'tanggal_kadaluarsa' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('obat', 'public');
        }

        Obat::create($data);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $data = $request->validate([
            'nama_obat' => 'required|string|max:255|unique:obats,nama_obat,' . $obat->id,
            'kategori' => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'tanggal_kadaluarsa' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($obat->foto) {
                Storage::disk('public')->delete($obat->foto);
            }
            $data['foto'] = $request->file('foto')->store('obat', 'public');
        }

        $obat->update($data);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diubah.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->foto) {
            Storage::disk('public')->delete($obat->foto);
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
