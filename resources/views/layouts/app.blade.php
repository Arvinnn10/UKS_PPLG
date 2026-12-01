<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi UKS') — UKS PPLG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f6f5f1;
            color: #1c1917;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-60 bg-white border-b md:border-b-0 md:border-r border-stone-200 flex-shrink-0">
        <div class="p-5 border-b border-stone-200 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-red-600 text-white flex items-center justify-center font-bold text-xl leading-none">+</div>
            <div>
                <div class="font-bold text-sm tracking-tight text-stone-900">UKS PPLG</div>
                <div class="text-xs text-stone-500">Unit Kesehatan Sekolah</div>
            </div>
        </div>

        <nav class="p-3 flex md:flex-col gap-1 overflow-x-auto">
            <a href="{{ route('kunjungan.index') }}"
               class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('kunjungan.*') ? 'bg-red-50 text-red-700' : 'text-stone-600 hover:bg-stone-100' }}">
                Riwayat Kunjungan
            </a>
            <a href="{{ route('siswa.index') }}"
               class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('siswa.*') ? 'bg-red-50 text-red-700' : 'text-stone-600 hover:bg-stone-100' }}">
                Data Siswa
            </a>
            <a href="{{ route('obat.index') }}"
               class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('obat.*') ? 'bg-red-50 text-red-700' : 'text-stone-600 hover:bg-stone-100' }}">
                Stok Obat & P3K
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-5 md:p-8 max-w-5xl">
        @if (session('success'))
            <div class="mb-5 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
