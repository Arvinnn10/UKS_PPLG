@extends('layouts.app')

@section('title', 'Edit Obat')

@section('content')
<div class="mb-4">
    <a href="{{ route('obat.index') }}" class="text-xs text-stone-500 hover:text-stone-800">&larr; Kembali ke Stok Obat</a>
</div>

<div class="bg-white border border-stone-200 p-6 rounded-xl max-w-lg">
    <h1 class="text-lg font-bold text-stone-900 mb-4">Edit Obat</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('obat.update', $obat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Obat</label>
            <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $obat->kategori) }}" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Jumlah Stok</label>
                <input type="number" name="jumlah_stok" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}" min="0" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan', $obat->satuan) }}" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Tanggal Kadaluarsa</label>
            <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa) }}" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Foto Obat (Opsional)</label>
            @if ($obat->foto)
                <img src="{{ asset('storage/' . $obat->foto) }}" alt="{{ $obat->nama_obat }}" class="w-16 h-16 object-cover rounded-lg border border-stone-200 mb-2">
            @endif
            <input type="file" name="foto" accept="image/*" class="w-full border border-stone-300 rounded-lg px-3 py-1.5 text-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
        </div>

        <div class="pt-2 flex gap-2">
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700">Update</button>
            <a href="{{ route('obat.index') }}" class="border border-stone-300 text-stone-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-stone-100">Batal</a>
        </div>
    </form>
</div>
@endsection
