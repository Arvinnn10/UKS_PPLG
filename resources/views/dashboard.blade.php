@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-stone-900">Dashboard UKS</h1>
        <p class="text-xs text-stone-500 mt-0.5">Ringkasan data kunjungan siswa dan ketersediaan obat</p>
    </div>
    <a href="{{ route('kunjungan.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition">
        + Catat Kunjungan
    </a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-stone-200 rounded-xl p-5">
        <div class="text-xs font-medium text-stone-500">Total Siswa</div>
        <div class="text-3xl font-bold text-stone-900 mt-2 tabular-nums">{{ $totalSiswa }}</div>
        <div class="text-[11px] text-stone-400 mt-1">Siswa terdaftar</div>
    </div>
    <div class="bg-white border border-stone-200 rounded-xl p-5">
        <div class="text-xs font-medium text-stone-500">Total Kunjungan</div>
        <div class="text-3xl font-bold text-stone-900 mt-2 tabular-nums">{{ $totalKunjungan }}</div>
        <div class="text-[11px] text-stone-400 mt-1">Semua riwayat</div>
    </div>
    <div class="bg-white border border-stone-200 rounded-xl p-5">
        <div class="text-xs font-medium text-stone-500">Kunjungan Bulan Ini</div>
        <div class="text-3xl font-bold text-red-600 mt-2 tabular-nums">{{ $kunjunganBulanIni }}</div>
        <div class="text-[11px] text-stone-400 mt-1">Periode {{ date('M Y') }}</div>
    </div>
    <div class="bg-white border border-stone-200 rounded-xl p-5">
        <div class="text-xs font-medium text-stone-500">Jenis Obat</div>
        <div class="text-3xl font-bold text-stone-900 mt-2 tabular-nums">{{ $totalObat }}</div>
        <div class="text-[11px] text-stone-400 mt-1">Obat &amp; P3K</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white border border-stone-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-200 flex items-center justify-between">
            <h2 class="text-sm font-bold text-stone-900">Kunjungan Terbaru</h2>
            <a href="{{ route('kunjungan.index') }}" class="text-xs font-medium text-red-600 hover:underline">Lihat semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50 text-left text-[11px] uppercase tracking-wider text-stone-500">
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Siswa</th>
                        <th class="px-5 py-3 font-semibold">Keluhan</th>
                        <th class="px-5 py-3 font-semibold">Obat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($kunjunganTerbaru as $item)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-5 py-3 text-stone-600 tabular-nums whitespace-nowrap">{{ $item->tanggal_kunjungan }}</td>
                            <td class="px-5 py-3">
                                <div class="font-medium text-stone-900">{{ $item->siswa->nama }}</div>
                                <div class="text-xs text-stone-500">{{ $item->siswa->kelas }}</div>
                            </td>
                            <td class="px-5 py-3 text-stone-700">{{ $item->keluhan }}</td>
                            <td class="px-5 py-3 text-stone-700">
                                @if ($item->obat)
                                    {{ $item->obat->nama_obat }}
                                    <span class="text-xs text-stone-500">({{ $item->jumlah_obat }})</span>
                                @else
                                    <span class="text-stone-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-stone-500">Belum ada data kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white border border-stone-200 rounded-xl p-5">
            <h2 class="text-sm font-bold text-stone-900 mb-3">Obat Sering Dipakai</h2>
            @forelse ($obatTerbanyak as $item)
                <div class="flex items-center justify-between py-2 text-sm border-b border-stone-100 last:border-0">
                    <span class="text-stone-700">{{ $item->obat->nama_obat ?? '-' }}</span>
                    <span class="px-2 py-0.5 rounded bg-stone-100 text-xs font-semibold text-stone-800 tabular-nums">{{ $item->total }} {{ $item->obat->satuan ?? '' }}</span>
                </div>
            @empty
                <p class="text-xs text-stone-500">Belum ada data pemakaian obat.</p>
            @endforelse
        </div>

        <div class="bg-white border border-stone-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-bold text-stone-900">Stok Menipis (&le; 10)</h2>
                <a href="{{ route('obat.index') }}" class="text-xs text-stone-500 hover:text-stone-800">Kelola</a>
            </div>
            @forelse ($obatMenipis as $item)
                <div class="flex items-center justify-between py-2 text-sm border-b border-stone-100 last:border-0">
                    <span class="text-stone-700">{{ $item->nama_obat }}</span>
                    <span class="px-2 py-0.5 rounded bg-red-50 text-red-700 text-xs font-medium tabular-nums">{{ $item->jumlah_stok }} {{ $item->satuan }}</span>
                </div>
            @empty
                <p class="text-xs text-emerald-700">Semua stok obat aman.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
