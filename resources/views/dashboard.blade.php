<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Dashboard</h1></x-slot>

    <p class="mb-6 text-slate-500">Halo, {{ Auth::user()->name }}. Berikut ringkasan usaha kos Anda.</p>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([
            ['Total kamar', $totalKamar],
            ['Kamar tersedia', $tersedia],
            ['Kamar terisi', $terisi],
            ['Total penyewa', $totalPenyewa],
            ['Pendapatan bulan ini', 'Rp ' . number_format($pendapatan, 0, ',', '.')],
            ['Tagihan belum dibayar', $belumBayar],
        ] as [$label, $nilai])
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold">{{ $nilai }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 rounded-2xl bg-white p-6 text-sm text-slate-500 shadow-sm">
        Grafik pendapatan dan riwayat pembayaran akan ditambahkan pada tahap grafik dan laporan.
    </div>
</x-app-layout>