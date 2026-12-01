<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — UKS PPLG</title>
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
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white border border-stone-200 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-6">
            <img src="{{ asset('images/logo-uks.png') }}" alt="Logo UKS" class="w-11 h-11 object-contain flex-shrink-0">
            <div>
                <h1 class="font-bold text-base text-stone-900">UKS PPLG</h1>
                <p class="text-xs text-stone-500">Masuk ke Sistem Informasi UKS</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="adminuksganteng@gmail.com  " class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required autofocus>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-600" required>
            </div>

            <button type="submit" class="w-full bg-red-600 text-white py-2.5 rounded-lg text-sm font-semibold hover:bg-red-700 transition">
                Masuk
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-stone-200 text-[11px] text-stone-500 space-y-1">
            <div><span class="font-semibold text-stone-700">Admin:</span> adminuksganteng@gmail.com / admin123</div>
            <div><span class="font-semibold text-stone-700">User:</span> useruks@gmail.com / user123</div>
        </div>
    </div>
</body>
</html>
