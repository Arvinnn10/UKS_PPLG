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
    <aside class="w-full md:w-64 bg-white border-b md:border-b-0 md:border-r border-stone-200 flex-shrink-0 md:sticky md:top-0 md:h-screen flex flex-col justify-between">
        <div>
            <div class="p-5 border-b border-stone-200 flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex-shrink-0">
                    <img src="{{ asset('images/logo-uks.png') }}" alt="Logo UKS" class="w-10 h-10 object-contain">
                </a>
                <div>
                    <div class="font-bold text-sm tracking-tight text-stone-900">UKS PPLG</div>
                    <div class="text-xs text-stone-500">Unit Kesehatan Sekolah</div>
                </div>
            </div>

            <nav class="p-3 flex md:flex-col gap-1 overflow-x-auto">
                <a href="{{ route('dashboard') }}"
                   class="px-3 py-2.5 rounded-lg text-sm font-medium transition whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-red-50 text-red-700' : 'text-stone-600 hover:bg-stone-100' }}">
                    Dashboard
                </a>
                <a href="{{ route('kunjungan.index') }}"
                   class="px-3 py-2.5 rounded-lg text-sm font-medium transition whitespace-nowrap {{ request()->routeIs('kunjungan.*') ? 'bg-red-50 text-red-700' : 'text-stone-600 hover:bg-stone-100' }}">
                    Riwayat Kunjungan
                </a>
                <a href="{{ route('siswa.index') }}"
                   class="px-3 py-2.5 rounded-lg text-sm font-medium transition whitespace-nowrap {{ request()->routeIs('siswa.*') ? 'bg-red-50 text-red-700' : 'text-stone-600 hover:bg-stone-100' }}">
                    Data Siswa
                </a>
                <a href="{{ route('obat.index') }}"
                   class="px-3 py-2.5 rounded-lg text-sm font-medium transition whitespace-nowrap {{ request()->routeIs('obat.*') ? 'bg-red-50 text-red-700' : 'text-stone-600 hover:bg-stone-100' }}">
                    Stok Obat & P3K
                </a>
            </nav>
        </div>

        <div class="hidden md:block p-4 border-t border-stone-200">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <div class="text-xs font-semibold text-stone-900">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] text-stone-500 uppercase">{{ auth()->user()->role }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg border border-stone-200 text-xs font-medium text-stone-700 hover:bg-red-50 hover:text-red-700 hover:border-red-200 transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 w-full min-w-0 p-5 md:p-8">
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
