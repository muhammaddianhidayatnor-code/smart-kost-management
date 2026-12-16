<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">Laporan</h1></x-slot>

    @php
        $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
        $laba = $pendapatan - $pengeluaran;
    @endphp

    <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-4 rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
        <label>Bulan laporan
            <input type="month" name="period" value="{{ $period }}" class="mt-2 block rounded-xl border-slate-300">
        </label>
        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-white">Tampilkan</button>
        <a href="{{ route('reports.pdf', ['period' => $period]) }}" target="_blank" class="rounded-xl border border-indigo-600 px-5 py-2.5 text-indigo-600">Unduh PDF</a>
    </form>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Pendapatan</p>
            <p class="mt-2 text-2xl font-bold text-green-600">{{ $rp($pendapatan) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Pengeluaran</p>
            <p class="mt-2 text-2xl font-bold text-red-600">{{ $rp($pengeluaran) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Laba bersih</p>
            <p class="mt-2 text-2xl font-bold {{ $laba >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $rp($laba) }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Total tunggakan (hari ini)</p>
            <p class="mt-2 text-2xl font-bold">{{ $rp($totalTunggakan) }}</p>
        </div>
    </div>

    <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold">Pembayaran bulan {{ $period }}</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        @foreach (['Tanggal', 'Kamar', 'Penyewa', 'Metode', 'Nominal'] as $judul)
                            <th class="px-3 py-2">{{ $judul }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="px-3 py-2">{{ $payment->paid_at->format('d-m-Y') }}</td>
                            <td class="px-3 py-2 font-semibold">{{ $payment->bill->booking->room->room_number }}</td>
                            <td class="px-3 py-2">{{ $payment->bill->booking->tenant->name }}</td>
                            <td class="px-3 py-2">{{ ucfirst($payment->method) }}</td>
                            <td class="px-3 py-2">{{ $rp($payment->amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-slate-500">Tidak ada pembayaran pada bulan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold">Pengeluaran bulan {{ $period }}</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        @foreach (['Tanggal', 'Kategori', 'Keterangan', 'Nominal'] as $judul)
                            <th class="px-3 py-2">{{ $judul }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($expenses as $expense)
                        <tr>
                            <td class="px-3 py-2">{{ $expense->spent_at->format('d-m-Y') }}</td>
                            <td class="px-3 py-2 font-semibold">{{ $expense->category }}</td>
                            <td class="px-3 py-2">{{ $expense->description }}</td>
                            <td class="px-3 py-2">{{ $rp($expense->amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-8 text-center text-slate-500">Tidak ada pengeluaran pada bulan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold">Tunggakan (lewat jatuh tempo)</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        @foreach (['Periode', 'Kamar', 'Penyewa', 'Jatuh tempo', 'Sisa'] as $judul)
                            <th class="px-3 py-2">{{ $judul }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($arrears as $bill)
                        <tr>
                            <td class="px-3 py-2">{{ $bill->period }}</td>
                            <td class="px-3 py-2 font-semibold">{{ $bill->booking->room->room_number }}</td>
                            <td class="px-3 py-2">{{ $bill->booking->tenant->name }}</td>
                            <td class="px-3 py-2">{{ $bill->due_date->format('d-m-Y') }}</td>
                            <td class="px-3 py-2 text-red-600">{{ $rp($bill->amount - ($bill->payments_sum_amount ?? 0)) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-slate-500">Tidak ada tunggakan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>