<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} - Daykos</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .apung { animation: apung 4s ease-in-out infinite; }
        @keyframes apung {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        @media (prefers-reduced-motion: reduce) { .apung { animation: none; } }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <main class="flex min-h-screen items-center justify-center p-6">
        <div class="w-full max-w-md text-center">
            <div class="apung mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-blue-600 text-white shadow-lg shadow-blue-600/30">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M3 11.5L12 4l9 7.5M5.5 10.2V20h13v-9.8M10 20v-5h4v5"/>
                </svg>
            </div>

            <p class="mt-8 text-7xl font-extrabold tracking-tight text-blue-600">{{ $kode }}</p>
            <h1 class="mt-2 text-2xl font-bold">{{ $judul }}</h1>
            <p class="mt-2 text-slate-500">{{ $pesan }}</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ url('/') }}" class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">Kembali ke Daykos</a>
                <button type="button" onclick="history.back()" class="rounded-xl border border-slate-300 bg-white px-6 py-3 font-semibold hover:bg-slate-50">Halaman sebelumnya</button>
            </div>
        </div>
    </main>
</body>
</html>