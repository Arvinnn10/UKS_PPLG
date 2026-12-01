@extends('layouts.app')

@section('title', 'Stok Obat & P3K')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <h1 class="text-xl font-bold text-stone-900">Stok Obat & Perlengkapan P3K</h1>
        <p class="text-xs text-stone-500 mt-0.5">Pantau ketersediaan dan tanggal kadaluarsa obat UKS</p>
    </div>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('obat.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition">
            + Tambah Obat
        </a>
    @endif
</div>

<form action="{{ route('obat.index') }}" method="GET" class="bg-white border border-stone-200 rounded-xl p-3 mb-4 flex flex-wrap items-center gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama obat atau kategori..." class="flex-1 min-w-[180px] border border-stone-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-red-600">
    <select name="stok" class="border border-stone-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-red-600">
        <option value="">Semua Stok</option>
        <option value="menipis" {{ request('stok') == 'menipis' ? 'selected' : '' }}>Stok Menipis (&le; 10)</option>
    </select>
    <button type="submit" class="bg-stone-800 text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-stone-900">Cari</button>
    @if (request('search') || request('stok'))
        <a href="{{ route('obat.index') }}" class="px-3 py-1.5 text-sm text-stone-500 hover:text-stone-800">Reset</a>
    @endif
</form>

<div class="bg-white border border-stone-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-200 bg-stone-50 text-left text-[11px] uppercase tracking-wider text-stone-500">
                    <th class="px-4 py-3 font-semibold">No</th>
                    <th class="px-4 py-3 font-semibold">Foto</th>
                    <th class="px-4 py-3 font-semibold">Nama Obat</th>
                    <th class="px-4 py-3 font-semibold">Kategori</th>
                    <th class="px-4 py-3 font-semibold">Stok</th>
                    <th class="px-4 py-3 font-semibold">Kadaluarsa</th>
                    @if (auth()->user()->role === 'admin')
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @forelse ($obat as $item)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-4 py-3 text-stone-500 tabular-nums">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_obat }}" class="w-11 h-11 object-cover rounded-lg border border-stone-200">
                            @else
                                <div class="w-11 h-11 rounded-lg bg-stone-100 border border-stone-200 flex items-center justify-center text-[10px] text-stone-400">
                                    No Foto
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $item->nama_obat }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $item->kategori }}</td>
                        <td class="px-4 py-3 tabular-nums">
                            <span class="px-2 py-0.5 rounded text-xs font-medium {{ $item->jumlah_stok <= 10 ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">
                                {{ $item->jumlah_stok }} {{ $item->satuan }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-stone-600 tabular-nums">{{ $item->tanggal_kadaluarsa }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('obat.edit', $item->id) }}" class="px-2.5 py-1 rounded border border-stone-300 text-stone-700 text-xs font-medium hover:bg-stone-100">Edit</a>
                                    <form action="{{ route('obat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                        <td colspan="7" class="px-4 py-8 text-center text-stone-500">Belum ada data obat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
