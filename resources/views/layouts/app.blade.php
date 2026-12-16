<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daykos</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">

@php
    $menu = [
        'Utama' => [
            ['Dashboard', 'dashboard', 'dashboard', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ],
        'Data' => [
            ['Data Kos', 'kost.edit', 'kost.*', 'M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6'],
            ['Data Kamar', 'rooms.index', 'rooms.*', 'M4 20V8a2 2 0 012-2h12a2 2 0 012 2v12M4 14h16M8 10h3'],
            ['Data Penyewa', 'tenants.index', 'tenants.*', 'M16 11a4 4 0 10-8 0 4 4 0 008 0zM4 21a8 8 0 0116 0'],
        ],
        'Transaksi' => [
            ['Booking & Kontrak', 'booking.index', 'booking.*', 'M4 7h16v13H4zM4 11h16M8 3v4M16 3v4'],
            ['Tagihan', 'bills.index', 'bills.*', 'M7 3h8l4 4v14H7zM15 3v4h4M10 12h6M10 16h6'],
            ['Pembayaran', 'payments.index', 'payments.*', 'M3 6h18v12H3zM3 10h18M7 15h3'],
            ['Pengeluaran', 'expenses.index', 'expenses.*', 'M12 4v14M6 12l6 6 6-6'],
        ],
        'Lainnya' => [
            ['Laporan', 'reports.index', 'reports.*', 'M4 20V4M4 20h16M8 16v-4M12 16V8M16 16v-6'],
            ['Pengumuman', 'announcements.index', 'announcements.*', 'M6 9a6 6 0 1112 0c0 6 2 7 2 7H4s2-1 2-7zM10 20a2 2 0 004 0'],
            ['Pengaturan', 'settings.index', 'settings.*', 'M4 7h10M18 7h2M4 17h2M10 17h10M14 5v4M6 15v4'],
        ],
    ];
@endphp

<div x-data="{ buka: false }" class="min-h-screen">

    {{-- Latar gelap saat sidebar dibuka di HP --}}
    <div x-show="buka" @click="buka = false" style="display: none;" class="fixed inset-0 z-20 bg-slate-900/40 lg:hidden"></div>

    <aside :class="buka ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-30 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white text-slate-600 transition-transform lg:translate-x-0">

        {{-- Logo Daykos: pintu kamar --}}
        <div class="flex items-center gap-3 px-6 py-6">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-600/30">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M6 21V4a1 1 0 011-1h10a1 1 0 011 1v17M4 21h16"/>
                    <circle cx="15" cy="12.5" r="1" fill="currentColor"/>
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block text-lg font-extrabold tracking-tight text-slate-800">Daykos</span>
                <span class="block text-xs text-slate-400">Kelola kos lebih mudah</span>
            </span>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 pb-4">
            @foreach ($menu as $grup => $items)
                <p class="px-4 pb-2 pt-5 text-xs font-semibold text-slate-400">{{ $grup }}</p>

                @foreach ($items as [$label, $route, $pola, $ikon])
                    @php($aktif = request()->routeIs($pola))
                    <a href="{{ route($route) }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $aktif ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="h-5 w-5 {{ $aktif ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $ikon }}"/></svg>
                        {{ $label }}
                    </a>
                @endforeach
            @endforeach
        </nav>

        <div class="border-t border-slate-200 p-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span class="min-w-0 flex-1 leading-tight">
                    <span class="block truncate text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</span>
                    <span class="block text-xs text-slate-400">Pemilik kos</span>
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full rounded-xl border border-slate-200 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 py-4 sm:px-8">
            <div class="flex items-center gap-3">
                <button type="button" @click="buka = true" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold lg:hidden">
                    Menu
                </button>
                @isset($header)
                    {{ $header }}
                @endisset
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-500 sm:block">{{ now()->format('d-m-Y') }}</span>
                <a href="{{ route('profile.edit') }}" class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </a>
            </div>
        </header>

        <main class="p-4 sm:p-8">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>