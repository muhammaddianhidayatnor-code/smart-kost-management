<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Kost Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">
<div x-data="{ buka: false }" class="min-h-screen">

    {{-- Latar gelap saat sidebar dibuka di HP --}}
    <div x-show="buka" @click="buka = false" style="display: none;" class="fixed inset-0 z-20 bg-slate-900/50 lg:hidden"></div>

    <aside :class="buka ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-30 flex w-64 -translate-x-full flex-col bg-slate-800 text-white transition-transform lg:translate-x-0">
        <div class="px-6 py-6 text-lg font-bold">Smart Kost</div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3">
            @foreach ([
                ['Dashboard', 'dashboard', 'dashboard'],
                ['Data Kos', 'kost.edit', 'kost.*'],
                ['Data Kamar', 'rooms.index', 'rooms.*'],
                ['Data Penyewa', 'tenants.index', 'tenants.*'],
                ['Booking & Kontrak', 'booking.index', 'booking.*'],
                ['Tagihan', 'bills.index', 'bills.*'],
                ['Pembayaran', 'payments.index', 'payments.*'],
                ['Pengeluaran', 'expenses.index', 'expenses.*'],
                ['Laporan', 'reports.index', 'reports.*'],
                ['Pengumuman', 'announcements.index', 'announcements.*'],
                ['Pengaturan', 'settings.index', 'settings.*'],
            ] as [$label, $route, $aktif])
                <a href="{{ route($route) }}"
                   class="block rounded-xl px-4 py-2.5 text-sm font-semibold {{ request()->routeIs($aktif) ? 'bg-indigo-600' : 'hover:bg-slate-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="p-3">
            @csrf
            <button type="submit" class="w-full rounded-xl border border-slate-600 py-2.5 text-sm font-semibold hover:bg-slate-700">
                Keluar
            </button>
        </form>
    </aside>

    <div class="lg:pl-64">
        <header class="flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 py-4 sm:px-8">
            <div class="flex items-center gap-3">
                <button type="button" @click="buka = true" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold lg:hidden">
                    Menu
                </button>
                @isset($header)
                    {{ $header }}
                @endisset
            </div>

            <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-indigo-600 hover:underline">
                {{ Auth::user()->name }}
            </a>
        </header>

        <main class="p-4 sm:p-8">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>