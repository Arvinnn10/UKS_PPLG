@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <h1 class="text-xl font-bold text-stone-900">Data Siswa</h1>
        <p class="text-xs text-stone-500 mt-0.5">Daftar siswa yang terdaftar di layanan UKS</p>
    </div>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('siswa.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition">
            + Tambah Siswa
        </a>
    @endif
</div>

<form action="{{ route('siswa.index') }}" method="GET" class="bg-white border border-stone-200 rounded-xl p-3 mb-4 flex flex-wrap items-center gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kelas..." class="flex-1 min-w-[180px] border border-stone-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-red-600">
    <select name="jurusan" class="border border-stone-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-red-600">
        <option value="">Semua Jurusan</option>
        <option value="PPLG" {{ request('jurusan') == 'PPLG' ? 'selected' : '' }}>PPLG</option>
        <option value="TJKT" {{ request('jurusan') == 'TJKT' ? 'selected' : '' }}>TJKT</option>
        <option value="Animasi" {{ request('jurusan') == 'Animasi' ? 'selected' : '' }}>Animasi</option>
        <option value="DKV" {{ request('jurusan') == 'DKV' ? 'selected' : '' }}>DKV</option>
    </select>
    <button type="submit" class="bg-stone-800 text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-stone-900">Cari</button>
    @if (request('search') || request('jurusan'))
        <a href="{{ route('siswa.index') }}" class="px-3 py-1.5 text-sm text-stone-500 hover:text-stone-800">Reset</a>
    @endif
</form>

<div class="bg-white border border-stone-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-200 bg-stone-50 text-left text-[11px] uppercase tracking-wider text-stone-500">
                    <th class="px-4 py-3 font-semibold">No</th>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Kelas</th>
                    <th class="px-4 py-3 font-semibold">Jurusan</th>
                    <th class="px-4 py-3 font-semibold">Jenis Kelamin</th>
                    <th class="px-4 py-3 font-semibold">No HP</th>
                    @if (auth()->user()->role === 'admin')
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @forelse ($siswa as $item)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-4 py-3 text-stone-500 tabular-nums">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $item->nama }}</td>
                        <td class="px-4 py-3 text-stone-700">{{ $item->kelas }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded bg-stone-100 text-stone-700 text-xs font-medium">{{ $item->jurusan }}</span>
                        </td>
                        <td class="px-4 py-3 text-stone-600">{{ $item->jenis_kelamin }}</td>
                        <td class="px-4 py-3 text-stone-600 tabular-nums">{{ $item->no_hp }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('siswa.edit', $item->id) }}" class="px-2.5 py-1 rounded border border-stone-300 text-stone-700 text-xs font-medium hover:bg-stone-100">Edit</a>
                                    <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-red-200 text-red-600 text-xs font-medium hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-stone-500">Belum ada data siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
