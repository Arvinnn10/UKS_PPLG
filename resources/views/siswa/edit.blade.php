@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
<div class="mb-4">
    <a href="{{ route('siswa.index') }}" class="text-xs text-stone-500 hover:text-stone-800">&larr; Kembali ke Data Siswa</a>
</div>

<div class="bg-white border border-stone-200 p-6 rounded-xl max-w-lg">
    <h1 class="text-lg font-bold text-stone-900 mb-4">Edit Siswa</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Kelas</label>
            <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Jurusan</label>
            <select name="jurusan" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
                <option value="PPLG" {{ old('jurusan', $siswa->jurusan) == 'PPLG' ? 'selected' : '' }}>PPLG</option>
                <option value="TJKT" {{ old('jurusan', $siswa->jurusan) == 'TJKT' ? 'selected' : '' }}>TJKT</option>
                <option value="Animasi" {{ old('jurusan', $siswa->jurusan) == 'Animasi' ? 'selected' : '' }}>Animasi</option>
                <option value="DKV" {{ old('jurusan', $siswa->jurusan) == 'DKV' ? 'selected' : '' }}>DKV</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
                <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1">No HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" maxlength="12" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
        </div>

        <div class="pt-2 flex gap-2">
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700">Update</button>
            <a href="{{ route('siswa.index') }}" class="border border-stone-300 text-stone-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-stone-100">Batal</a>
        </div>
    </form>
</div>
@endsection
