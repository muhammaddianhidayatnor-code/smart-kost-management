<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-extrabold">Dashboard</h1></x-slot>

    @php
        $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
        $rooms = \App\Models\Room::orderBy('room_number')->get();
        $hunian = $totalKamar > 0 ? round($terisi / $totalKamar * 100) : 0;
    @endphp

    {{-- Sapaan dan tombol cepat --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold">Selamat datang, {{ Auth::user()->name }}</h2>
            <p class="text-sm text-slate-500">{{ now()->format('d-m-Y') }}</p>
        </div>
        <div class="flex gap-3 text-sm font-semibold">
            <a href="{{ route('booking.create') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 hover:bg-slate-50">Tambah booking</a>
            <a href="{{ route('payments.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-white hover:bg-indigo-700">Catat pembayaran</a>
        </div>
    </div>

    {{-- Denah kamar --}}
    <section class="mt-6 rounded-2xl bg-white p-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-bold">Denah kamar</h2>
                <p class="text-sm text-slate-500">Klik sebuah kamar untuk mengubah datanya.</p>
            </div>
            <div class="flex items-center gap-5 text-sm">
                <span class="flex items-center gap-2"><span class="h-3 w-3 rounded bg-indigo-600"></span>Terisi {{ $terisi }}</span>
                <span class="flex items-center gap-2"><span class="h-3 w-3 rounded border-2 border-green-500"></span>Kosong {{ $tersedia }}</span>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-[repeat(auto-fill,minmax(5rem,1fr))] gap-3">
            @forelse ($rooms as $room)
                <a href="{{ route('rooms.edit', $room) }}"
                   class="flex h-20 flex-col items-center justify-center rounded-xl text-center transition hover:-translate-y-0.5 {{ $room->status === 'terisi' ? 'bg-indigo-600 text-white' : 'border-2 border-green-500 bg-green-50 text-green-700' }}">
                    <span class="text-lg font-extrabold">{{ $room->room_number }}</span>
                    <span class="text-xs">{{ $room->status === 'terisi' ? 'Terisi' : 'Kosong' }}</span>
                </a>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-300 py-10 text-center text-sm text-slate-500">
                    Belum ada kamar. <a href="{{ route('rooms.create') }}" class="font-semibold text-indigo-600">Tambah kamar pertama</a>
                </p>
            @endforelse
        </div>
    </section>

    {{-- Strip angka --}}
    <section class="mt-6 grid gap-px overflow-hidden rounded-2xl bg-slate-200 ring-1 ring-slate-200 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Pendapatan bulan ini', $rp($pendapatan), 'text-green-600'],
            ['Tagihan belum dibayar', $belumBayar, 'text-red-600'],
            ['Total penyewa', $totalPenyewa, 'text-slate-800'],
            ['Tingkat hunian', $hunian . '%', 'text-indigo-600'],
        ] as [$label, $nilai, $warna])
            <div class="bg-white p-5">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-extrabold {{ $warna }}">{{ $nilai }}</p>
            </div>
        @endforeach
    </section>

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
                        <span class="font-semibold text-green-600">{{ $rp($payment->amount) }}</span>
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
                        <span class="font-semibold">{{ $rp($bill->amount) }}</span>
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
                        { label: 'Pendapatan', data: @json($seriePendapatan), backgroundColor: '#2563EB', borderRadius: 6 },
                        { label: 'Pengeluaran', data: @json($seriePengeluaran), backgroundColor: '#F59E0B', borderRadius: 6 },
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