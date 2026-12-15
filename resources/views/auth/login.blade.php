<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Smart Kost Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <main class="min-h-screen flex items-center justify-center p-4 sm:p-8">
        <div class="w-full max-w-5xl grid lg:grid-cols-2 bg-white rounded-3xl overflow-hidden shadow-xl">

            {{-- Panel kiri: hanya tampil di layar besar --}}
            <section class="hidden lg:flex flex-col justify-between gap-10 bg-slate-800 text-white p-12">
                <p class="text-lg font-bold">Smart Kost Management</p>

                {{-- Hiasan: jendela kamar kos --}}
                <div class="grid grid-cols-4 gap-3 max-w-xs" aria-hidden="true">
                    @foreach ([1, 0, 0, 1, 0, 1, 1, 0, 1, 1, 0, 2] as $lampu)
                        <div class="h-20 rounded-t-full {{ $lampu === 1 ? 'bg-indigo-600' : ($lampu === 2 ? 'bg-green-600' : 'bg-slate-700') }}"></div>
                    @endforeach
                </div>

                <div>
                    <h2 class="text-3xl font-bold leading-snug">Semua urusan kos, dalam satu tempat.</h2>
                    <p class="mt-3 text-slate-300 leading-relaxed">Pantau kamar, penyewa, tagihan, dan pemasukan tanpa catatan manual.</p>
                </div>
            </section>

            {{-- Panel kanan: form login --}}
            <section class="p-8 sm:p-12 lg:py-16">
                <p class="lg:hidden mb-8 font-bold text-indigo-600">Smart Kost Management</p>

                <h1 class="text-2xl font-bold">Masuk ke akun Anda</h1>
                <p class="mt-2 text-sm text-slate-500">Gunakan email dan kata sandi pemilik kos.</p>

                @if (session('status'))
                    <div class="mt-6 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block mb-2 text-sm font-semibold">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               required autofocus autocomplete="username" placeholder="nama@email.com"
                               class="w-full rounded-xl border-slate-300 px-4 py-3 focus:border-indigo-600 focus:ring-indigo-600">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-data="{ tampil: false }">
                        <label for="password" class="block mb-2 text-sm font-semibold">Kata sandi</label>
                        <div class="relative">
                            <input id="password" type="password" :type="tampil ? 'text' : 'password'" name="password"
                                   required autocomplete="current-password" placeholder="Masukkan kata sandi"
                                   class="w-full rounded-xl border-slate-300 px-4 py-3 pr-28 focus:border-indigo-600 focus:ring-indigo-600">
                            <button type="button" @click="tampil = !tampil"
                                    class="absolute inset-y-0 right-0 px-4 text-sm font-semibold text-indigo-600"
                                    x-text="tampil ? 'Sembunyikan' : 'Lihat'">Lihat</button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
                        <label for="remember_me" class="inline-flex items-center gap-2">
                            <input id="remember_me" type="checkbox" name="remember"
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-semibold text-indigo-600 hover:underline">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                        Masuk
                    </button>
                </form>
            </section>
        </div>
    </main>
</body>
</html>