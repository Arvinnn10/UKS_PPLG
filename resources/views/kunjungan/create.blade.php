@extends('layouts.app')

@section('title', 'Tambah Kunjungan')

@section('content')
<div class="mb-4">
    <a href="{{ route('kunjungan.index') }}" class="text-xs text-stone-500 hover:text-stone-800">&larr; Kembali ke Riwayat Kunjungan</a>
</div>

<div class="bg-white border border-stone-200 p-6 rounded-xl max-w-lg">
    <h1 class="text-lg font-bold text-stone-900 mb-4">Catat Kunjungan UKS</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kunjungan.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Siswa</label>
            <select name="siswa_id" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach ($siswa as $s)
                    <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->nama }} ({{ $s->kelas }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Tanggal Kunjungan</label>
            <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Keluhan</label>
            <input type="text" name="keluhan" value="{{ old('keluhan') }}" placeholder="Contoh: Pusing / Demam" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div class="col-span-2">
                <label class="block text-xs font-semibold text-stone-700 mb-1">Obat (Opsional)</label>
                <select name="obat_id" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600">
                    <option value="">-- Tidak Ada Obat --</option>
                    @foreach ($obat as $o)
                        <option value="{{ $o->id }}" {{ old('obat_id') == $o->id ? 'selected' : '' }}>
                            {{ $o->nama_obat }} (Stok: {{ $o->jumlah_stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Jumlah</label>
                <input type="number" name="jumlah_obat" value="{{ old('jumlah_obat', 0) }}" min="0" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
            </div>
        </div>

        <div class="pt-2 flex gap-2">
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700">Simpan</button>
            <a href="{{ route('kunjungan.index') }}" class="border border-stone-300 text-stone-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-stone-100">Batal</a>
        </div>
    </form>
</div>
@endsection
