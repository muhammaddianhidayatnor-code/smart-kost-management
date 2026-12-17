<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>Masuk - Daykos</title><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Jendela dan bintang berkedip */
        .kedip { animation: kedip 4s ease-in-out infinite; }
        @keyframes kedip {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.2; }
        }

        /* Elemen muncul dari bawah satu per satu */
        .muncul { animation: naik 0.6s cubic-bezier(0.2, 0.7, 0.2, 1) both; }
        @keyframes naik {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: none; }
        }

        /* Kartu logo melayang pelan */
        .apung { animation: apung 6s ease-in-out infinite; }
        @keyframes apung {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* Hormati pengguna yang mematikan animasi di perangkatnya */
        @media (prefers-reduced-motion: reduce) {
            .kedip, .muncul, .apung { animation: none; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">

@php
    // Pakai foto jika ada di public/images/login-bg.jpg, kalau tidak pakai ilustrasi
    $adaFoto = file_exists(public_path('images/login-bg.jpg'));

    // Gedung: [posisi x, lebar, tinggi]
    $gedung = [[0, 90, 320], [80, 70, 420], [140, 100, 280], [230, 80, 380], [300, 110, 460], [400, 70, 300], [460, 90, 400], [540, 80, 340]];

    $fitur = [
        'Tagihan bulanan dibuat otomatis',
        'Cicilan dan pembayaran tercatat rapi',
        'Denah kamar terisi dan kosong',
        'Laporan keuangan siap cetak PDF',
    ];
@endphp

    <main class="min-h-screen flex items-center justify-center p-4 sm:p-8">
        <div class="muncul w-full max-w-5xl grid lg:grid-cols-2 bg-white rounded-3xl overflow-hidden shadow-xl">

            {{-- Panel kiri: hanya tampil di layar besar --}}
            <section class="relative hidden min-h-[680px] overflow-hidden bg-[#0b1f4d] text-white lg:flex">

                {{-- Latar: foto atau ilustrasi kota malam --}}
                @if ($adaFoto)
                    <img src="{{ asset('images/login-bg.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                @else
                    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 600 800" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
                        <defs>
                            <linearGradient id="langit" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#0b1f4d"/>
                                <stop offset="1" stop-color="#1d4ed8"/>
                            </linearGradient>
                        </defs>
                        <rect width="600" height="800" fill="url(#langit)"/>
                        <circle cx="470" cy="130" r="34" fill="#e0f2fe" opacity="0.9"/>

                        @foreach ([[60, 90], [150, 50], [250, 110], [340, 60], [560, 60], [420, 40]] as [$sx, $sy])
                            <circle class="kedip" cx="{{ $sx }}" cy="{{ $sy }}" r="1.6" fill="#ffffff" style="animation-delay: {{ $sx % 5 }}s"/>
                        @endforeach

                        @foreach ($gedung as [$gx, $gw, $gh])
                            <rect x="{{ $gx }}" y="{{ 800 - $gh }}" width="{{ $gw }}" height="{{ $gh }}" fill="#0a1a3f" opacity="0.95"/>
                            @for ($r = 0; $r < intdiv($gh - 24, 26); $r++)
                                @for ($c = 0; $c < intdiv($gw - 16, 18); $c++)
                                    @if ((($gx + $r * 7 + $c * 13) % 5) < 2)
                                        <rect class="kedip" x="{{ $gx + 10 + $c * 18 }}" y="{{ 800 - $gh + 16 + $r * 26 }}" width="8" height="12" rx="1.5" fill="#fde68a"
                                              style="animation-delay: {{ (($gx + $r * 3 + $c * 5) % 9) / 2 }}s"/>
                                    @endif
                                @endfor
                            @endfor
                        @endforeach
                    </svg>
                @endif

                {{-- Lapisan gelap tipis agar tulisan mudah dibaca --}}
                <div class="absolute inset-0 bg-gradient-to-b from-[#0b1f4d]/75 via-[#0b1f4d]/30 to-[#0b1f4d]/70"></div>

                {{-- Isi panel --}}
                <div class="relative flex w-full flex-col justify-between gap-8 p-12">
                    <div class="apung inline-flex w-fit items-center gap-3 rounded-2xl border border-white/20 bg-white/10 px-4 py-3 backdrop-blur">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M3 11.5L12 4l9 7.5M5.5 10.2V20h13v-9.8M10 20v-5h4v5"/>
                            </svg>
                        </span>
                        <span class="text-xl font-extrabold tracking-tight">Daykos</span>
                    </div>

                    <div class="muncul" style="animation-delay: 0.3s">
                        <h2 class="text-3xl font-bold leading-snug">Semua urusan kos, dalam satu tempat.</h2>
                        <p class="mt-3 text-blue-100 leading-relaxed">Pantau kamar, penyewa, tagihan, dan pemasukan tanpa catatan manual.</p>
                    </div>

                    <ul class="space-y-3">
                        @foreach ($fitur as $i => $teks)
                            <li class="muncul flex items-center gap-3 rounded-xl border border-white/15 bg-white/10 px-4 py-2.5 text-sm backdrop-blur"
                                style="animation-delay: {{ 0.5 + $i * 0.12 }}s">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-400 text-slate-900">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                </span>
                                {{ $teks }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            {{-- Panel kanan: form login --}}
            <section class="p-8 sm:p-12 lg:py-16">
                {{-- Logo untuk tampilan HP --}}
                <div class="muncul mb-8 flex items-center gap-2 lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M3 11.5L12 4l9 7.5M5.5 10.2V20h13v-9.8M10 20v-5h4v5"/>
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold text-slate-800">Daykos</span>
                </div>

                <h1 class="muncul text-2xl font-bold" style="animation-delay: 0.15s">Masuk ke akun Anda</h1>
                <p class="muncul mt-2 text-sm text-slate-500" style="animation-delay: 0.25s">Gunakan email dan kata sandi pemilik kos.</p>

                @if (session('status'))
                    <div class="mt-6 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    <div class="muncul" style="animation-delay: 0.35s">
                        <label for="email" class="block mb-2 text-sm font-semibold">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               required autofocus autocomplete="username" placeholder="nama@email.com"
                               class="w-full rounded-xl border-slate-300 px-4 py-3 transition focus:border-blue-600 focus:ring-blue-600">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="muncul" style="animation-delay: 0.45s" x-data="{ tampil: false }">
                        <label for="password" class="block mb-2 text-sm font-semibold">Kata sandi</label>
                        <div class="relative">
                            <input id="password" type="password" :type="tampil ? 'text' : 'password'" name="password"
                                   required autocomplete="current-password" placeholder="Masukkan kata sandi"
                                   class="w-full rounded-xl border-slate-300 px-4 py-3 pr-28 transition focus:border-blue-600 focus:ring-blue-600">
                            <button type="button" @click="tampil = !tampil"
                                    class="absolute inset-y-0 right-0 px-4 text-sm font-semibold text-blue-600"
                                    x-text="tampil ? 'Sembunyikan' : 'Lihat'">Lihat</button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="muncul flex flex-wrap items-center justify-between gap-3 text-sm" style="animation-delay: 0.55s">
                        <label for="remember_me" class="inline-flex items-center gap-2">
                            <input id="remember_me" type="checkbox" name="remember"
                                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 hover:underline">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    <button type="submit" style="animation-delay: 0.65s"
                            class="muncul w-full rounded-xl bg-blue-600 py-3 font-semibold text-white transition hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/30 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                        Masuk
                    </button>
                </form>
            </section>
        </div>
    </main>
</body>
</html>