@extends('layouts.app')

@section('title', 'Riwayat Kunjungan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <h1 class="text-xl font-bold text-stone-900">Riwayat Kunjungan UKS</h1>
        <p class="text-xs text-stone-500 mt-0.5">Catatan siswa yang berkunjung dan obat yang diberikan</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('kunjungan.exportPdf') }}" class="border border-stone-300 bg-white text-stone-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-stone-100 transition">
            Export PDF
        </a>
        <a href="{{ route('kunjungan.exportExcel') }}" class="border border-stone-300 bg-white text-stone-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-stone-100 transition">
            Export Excel
        </a>
        <a href="{{ route('kunjungan.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition">
            + Catat Kunjungan
        </a>
    </div>
</div>

<form action="{{ route('kunjungan.index') }}" method="GET" class="bg-white border border-stone-200 rounded-xl p-3 mb-4 flex flex-wrap items-center gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa atau keluhan..." class="flex-1 min-w-[180px] border border-stone-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-red-600">
    <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="border border-stone-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:border-red-600">
    <button type="submit" class="bg-stone-800 text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-stone-900">Cari</button>
    @if (request('search') || request('tanggal'))
        <a href="{{ route('kunjungan.index') }}" class="px-3 py-1.5 text-sm text-stone-500 hover:text-stone-800">Reset</a>
    @endif
</form>

<div class="bg-white border border-stone-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-200 bg-stone-50 text-left text-[11px] uppercase tracking-wider text-stone-500">
                    <th class="px-4 py-3 font-semibold">No</th>
                    <th class="px-4 py-3 font-semibold">Tanggal</th>
                    <th class="px-4 py-3 font-semibold">Siswa</th>
                    <th class="px-4 py-3 font-semibold">Keluhan</th>
                    <th class="px-4 py-3 font-semibold">Obat Diberikan</th>
                    @if (auth()->user()->role === 'admin')
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @forelse ($kunjungan as $item)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-4 py-3 text-stone-500 tabular-nums">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 text-stone-600 tabular-nums">{{ $item->tanggal_kunjungan }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-stone-900">{{ $item->siswa->nama }}</div>
                            <div class="text-xs text-stone-500">{{ $item->siswa->kelas }}</div>
                        </td>
                        <td class="px-4 py-3 text-stone-700">{{ $item->keluhan }}</td>
                        <td class="px-4 py-3">
                            @if ($item->obat)
                                <span class="text-stone-900 font-medium">{{ $item->obat->nama_obat }}</span>
                                <span class="text-xs text-stone-500">({{ $item->jumlah_obat }} {{ $item->obat->satuan }})</span>
                            @else
                                <span class="text-stone-400">-</span>
                            @endif
                        </td>
                        @if (auth()->user()->role === 'admin')
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('kunjungan.edit', $item->id) }}" class="px-2.5 py-1 rounded border border-stone-300 text-stone-700 text-xs font-medium hover:bg-stone-100">Edit</a>
                                    <form action="{{ route('kunjungan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                        <td colspan="6" class="px-4 py-8 text-center text-stone-500">Belum ada data kunjungan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
