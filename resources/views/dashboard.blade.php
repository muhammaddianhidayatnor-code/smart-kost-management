<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Dashboard</h1></x-slot>

    @php($rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'))

    <p class="mb-6 text-slate-500">Halo, {{ Auth::user()->name }}. Berikut ringkasan usaha kos Anda.</p>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([
            ['Total kamar', $totalKamar],
            ['Kamar tersedia', $tersedia],
            ['Kamar terisi', $terisi],
            ['Total penyewa', $totalPenyewa],
            ['Pendapatan bulan ini', $rp($pendapatan)],
            ['Tagihan belum dibayar', $belumBayar],
        ] as [$label, $nilai])
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold">{{ $nilai }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold">Pendapatan dan pengeluaran 6 bulan terakhir</h2>
        <div class="mt-4 h-72">
            <canvas id="grafik"></canvas>
        </div>
    </section>

    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-bold">Pembayaran terbaru</h2>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @forelse ($terbaru as $payment)
                    <li class="flex items-center justify-between py-3">
                        <span>
                            <span class="font-semibold">Kamar {{ $payment->bill->booking->room->room_number }}</span>
                            - {{ $payment->bill->booking->tenant->name }}
                            <span class="block text-xs text-slate-500">{{ $payment->paid_at->format('d-m-Y') }}</span>
                        </span>
                        <span class="font-semibold text-green-600">{{ $rp($payment->amount) }}</span>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">Belum ada pembayaran.</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-bold">Tagihan akan jatuh tempo</h2>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @forelse ($jatuhTempo as $bill)
                    <li class="flex items-center justify-between py-3">
                        <span>
                            <span class="font-semibold">Kamar {{ $bill->booking->room->room_number }}</span>
                            - {{ $bill->booking->tenant->name }}
                            <span class="block text-xs text-slate-500">Jatuh tempo {{ $bill->due_date->format('d-m-Y') }}</span>
                        </span>
                        <span class="font-semibold">{{ $rp($bill->amount) }}</span>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">Tidak ada tagihan yang akan jatuh tempo.</li>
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
                        { label: 'Pendapatan', data: @json($seriePendapatan), backgroundColor: '#4F46E5' },
                        { label: 'Pengeluaran', data: @json($seriePengeluaran), backgroundColor: '#1E293B' },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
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