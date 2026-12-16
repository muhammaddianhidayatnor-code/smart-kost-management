<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-extrabold">Dashboard</h1></x-slot>

    @php
        $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
        $hunian = $totalKamar > 0 ? round($terisi / $totalKamar * 100) : 0;
    @endphp

    {{-- Banner sambutan dan tingkat hunian --}}
    <div class="rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-600 to-slate-800 p-8 text-white shadow-lg shadow-indigo-600/20">
        <p class="text-sm text-indigo-100">{{ now()->format('d-m-Y') }}</p>
        <h2 class="mt-1 text-2xl font-extrabold">Halo, {{ Auth::user()->name }}</h2>
        <p class="mt-2 text-sm text-indigo-100">
            Tingkat hunian saat ini {{ $hunian }}% ({{ $terisi }} dari {{ $totalKamar }} kamar terisi).
        </p>
        <div class="mt-5 h-2 w-full max-w-md overflow-hidden rounded-full bg-white/20">
            <div class="h-full rounded-full bg-green-400" style="width: {{ $hunian }}%"></div>
        </div>
    </div>

    {{-- Kartu statistik --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([
            ['Total kamar', $totalKamar, 'bg-slate-100 text-slate-700', 'M4 20V8a2 2 0 012-2h12a2 2 0 012 2v12M4 14h16M8 10h3'],
            ['Kamar tersedia', $tersedia, 'bg-green-50 text-green-600', 'M5 13l4 4L19 7'],
            ['Kamar terisi', $terisi, 'bg-indigo-50 text-indigo-600', 'M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6'],
            ['Total penyewa', $totalPenyewa, 'bg-slate-100 text-slate-700', 'M16 11a4 4 0 10-8 0 4 4 0 008 0zM4 21a8 8 0 0116 0'],
            ['Pendapatan bulan ini', $rp($pendapatan), 'bg-green-50 text-green-600', 'M3 6h18v12H3zM3 10h18M7 15h3'],
            ['Tagihan belum dibayar', $belumBayar, 'bg-red-50 text-red-600', 'M7 3h8l4 4v14H7zM15 3v4h4M10 12h6M10 16h6'],
        ] as [$label, $nilai, $warna, $ikon])
            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $warna }}">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $ikon }}"/></svg>
                </span>
                <span>
                    <span class="block text-sm text-slate-500">{{ $label }}</span>
                    <span class="block text-2xl font-extrabold">{{ $nilai }}</span>
                </span>
            </div>
        @endforeach
    </div>

    {{-- Grafik --}}
    <section class="mt-6 rounded-2xl bg-white p-6">
        <h2 class="font-bold">Pendapatan dan pengeluaran</h2>
        <p class="text-sm text-slate-500">6 bulan terakhir</p>
        <div class="mt-4 h-72">
            <canvas id="grafik"></canvas>
        </div>
    </section>

    {{-- Daftar ringkas --}}
    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        <section class="rounded-2xl bg-white p-6">
            <h2 class="font-bold">Pembayaran terbaru</h2>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @forelse ($terbaru as $payment)
                    <li class="flex items-center justify-between py-3">
                        <span>
                            <span class="font-semibold">Kamar {{ $payment->bill->booking->room->room_number }}</span>
                            - {{ $payment->bill->booking->tenant->name }}
                            <span class="block text-xs text-slate-500">{{ $payment->paid_at->format('d-m-Y') }}</span>
                        </span>
                        <span class="rounded-full bg-green-50 px-3 py-1 font-semibold text-green-600">{{ $rp($payment->amount) }}</span>
                    </li>
                @empty
                    <li class="py-8 text-center text-slate-500">Belum ada pembayaran.</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-2xl bg-white p-6">
            <h2 class="font-bold">Tagihan akan jatuh tempo</h2>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @forelse ($jatuhTempo as $bill)
                    <li class="flex items-center justify-between py-3">
                        <span>
                            <span class="font-semibold">Kamar {{ $bill->booking->room->room_number }}</span>
                            - {{ $bill->booking->tenant->name }}
                            <span class="block text-xs text-slate-500">Jatuh tempo {{ $bill->due_date->format('d-m-Y') }}</span>
                        </span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold">{{ $rp($bill->amount) }}</span>
                    </li>
                @empty
                    <li class="py-8 text-center text-slate-500">Tidak ada tagihan yang akan jatuh tempo.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <script>
        window.addEventListener('load', function () {
            new Chart(document.getElementById('grafik'), {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [
                        { label: 'Pendapatan', data: @json($seriePendapatan), backgroundColor: '#4F46E5', borderRadius: 8 },
                        { label: 'Pengeluaran', data: @json($seriePengeluaran), backgroundColor: '#1E293B', borderRadius: 8 },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            ticks: { callback: function (nilai) { return 'Rp ' + nilai.toLocaleString('id-ID'); } },
                        },
                    },
                },
            });
        });
    </script>
</x-app-layout>